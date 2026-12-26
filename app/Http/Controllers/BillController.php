<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillRequest;
use App\Models\Bill;
use App\Models\Lease;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BillController extends Controller
{
    public function index(): View
    {
        return view('bills.index', [
            'bills' => Bill::query()->with(['lease.tenant', 'lease.room'])
                ->orderByDesc('period')->orderByDesc('id')->simplePaginate(20),
        ]);
    }

    public function create(Lease $lease): View
    {
        return view('bills.form', ['lease' => $lease->load(['room', 'tenant'])]);
    }

    public function store(StoreBillRequest $request, Lease $lease): RedirectResponse
    {
        $period = Carbon::createFromFormat('!Y-m', $request->validated('period'));

        try {
            DB::transaction(function () use ($request, $lease, $period): void {
                $current = Lease::query()->lockForUpdate()->findOrFail($lease->id);

                if ($current->starts_on->gt($period->copy()->endOfMonth()) || $current->ends_on->lt($period)) {
                    throw ValidationException::withMessages(['period' => 'Periode harus beririsan dengan masa sewa.']);
                }

                $bill = Bill::create([
                    'lease_id' => $current->id,
                    'period' => $period->toDateString(),
                    'amount' => $current->monthly_rate,
                    'status' => 'belum_lunas',
                ]);

                DB::table('bill_status_histories')->insert([
                    'bill_id' => $bill->id,
                    'user_id' => $request->user()->id,
                    'status_after' => $bill->status,
                    'created_at' => now(),
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['period' => 'Tagihan bulan ini sudah tercatat untuk masa sewa tersebut.']);
        }

        return to_route('admin.bills.index')->with('success', 'Tagihan berhasil dicatat.');
    }
}
