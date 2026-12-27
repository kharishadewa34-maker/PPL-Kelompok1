<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with('bill.lease.tenant')->latest('id')->simplePaginate(20);

        return view('payments.index', ['payments' => $payments, 'admin' => true]);
    }

    public function show(Payment $payment): View
    {
        return view('payments.show', [
            'payment' => $payment->load('bill.lease.tenant'),
            'paymentHistory' => DB::table('payment_status_histories')->where('payment_id', $payment->id)->latest('id')
                ->simplePaginate(15, ['*'], 'payment_page')->withQueryString(),
            'billHistory' => DB::table('bill_status_histories')->where('bill_id', $payment->bill_id)->latest('id')
                ->simplePaginate(15, ['*'], 'bill_page')->withQueryString(),
        ]);
    }

    public function mine(Request $request): View
    {
        $payments = Payment::whereHas('bill', fn (Builder $bill) => $bill->ownedBy($request->user()))
            ->whereNotNull('confirmed_at')->with('bill.lease.tenant')->latest('confirmed_at')->simplePaginate(20);

        return view('payments.index', ['payments' => $payments, 'admin' => false]);
    }

    public function create(Request $request, Bill $bill): View
    {
        Bill::ownedBy($request->user())->findOrFail($bill->id);
        abort_if($bill->status === 'lunas' || $bill->payment()->exists(), 409);

        return view('payments.form', compact('bill'));
    }

    public function store(StorePaymentRequest $request, Bill $bill): RedirectResponse
    {
        Bill::ownedBy($request->user())->findOrFail($bill->id);
        $proof = $request->file('proof');
        $path = $proof?->store('payment-proofs', 'local');
        if ($proof && ! $path) {
            throw ValidationException::withMessages(['proof' => 'Bukti pembayaran gagal disimpan.']);
        }

        try {
            DB::transaction(function () use ($request, $bill, $path): void {
                $lockedBill = Bill::ownedBy($request->user())->lockForUpdate()->findOrFail($bill->id);
                if ($lockedBill->status === 'lunas' || $lockedBill->payment()->exists()) {
                    throw ValidationException::withMessages(['information' => 'Tagihan sudah dibayar atau menunggu verifikasi.']);
                }

                $payment = $lockedBill->payment()->create([
                    'information' => $request->validated('information'),
                    'proof_path' => $path,
                ]);
                DB::table('payment_status_histories')->insert([
                    'payment_id' => $payment->id,
                    'user_id' => $request->user()->id,
                    'status_after' => 'diajukan',
                    'created_at' => now(),
                ]);
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        return to_route('penghuni.bills.index')->with('success', 'Pembayaran diajukan untuk diverifikasi.');
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $review = $request->validate([
            'decision' => ['required', Rule::in(['pending', 'confirmed', 'paid'])],
            'review_note' => ['required_unless:decision,paid', 'nullable', 'string', 'max:2000'],
        ], [
            'decision.required' => 'Pilih hasil pemeriksaan.',
            'review_note.required_unless' => 'Isi catatan untuk menjelaskan hasil pemeriksaan.',
        ]);
        $note = $review['review_note'] ?? null;
        $decision = $review['decision'];

        $saved = DB::transaction(function () use ($request, $payment, $note, $decision): bool {
            $bill = Bill::lockForUpdate()->findOrFail($payment->bill_id);
            $payment = $bill->payment()->firstOrFail();
            if ($payment->confirmed_at !== null) {
                return false;
            }

            $timestamp = now();
            $payment->update([
                'confirmed_at' => $decision === 'pending' ? null : $timestamp,
                'review_note' => $note,
            ]);
            DB::table('payment_status_histories')->insert([
                'payment_id' => $payment->id,
                'user_id' => $request->user()->id,
                'status_before' => $decision === 'pending' ? null : 'diajukan',
                'status_after' => $decision === 'pending' ? null : 'terverifikasi',
                'review_note' => $note,
                'created_at' => $timestamp,
            ]);
            if ($decision === 'paid' && $bill->status !== 'lunas') {
                DB::table('bill_status_histories')->insert([
                    'bill_id' => $bill->id,
                    'user_id' => $request->user()->id,
                    'status_before' => $bill->status,
                    'status_after' => 'lunas',
                    'created_at' => $timestamp,
                ]);
                $bill->update(['status' => 'lunas']);
            }

            return true;
        });

        if (! $saved) {
            return to_route('admin.payments.index')->withErrors(['decision' => 'Pembayaran ini sudah terverifikasi.']);
        }

        return to_route('admin.payments.index')->with('success', match ($decision) {
            'pending' => 'Catatan disimpan. Pembayaran masih menunggu verifikasi.',
            'confirmed' => 'Pembayaran terverifikasi. Tagihan masih belum lunas.',
            'paid' => 'Pembayaran terverifikasi dan tagihan lunas.',
        });
    }

    public function proof(Payment $payment): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($payment->proof_path && $disk->exists($payment->proof_path), 404);

        return $disk->download($payment->proof_path);
    }
}
