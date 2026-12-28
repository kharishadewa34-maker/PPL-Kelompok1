<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    private const array PREVIOUS_STATUS = [
        'diproses' => 'diajukan',
        'selesai' => 'diproses',
    ];

    public function index(): View
    {
        return view('complaints.index', [
            'complaints' => Complaint::query()->with('reporter:id,name')->orderByDesc('id')->simplePaginate(20),
        ]);
    }

    public function show(Complaint $complaint): View
    {
        return view('complaints.show', [
            'complaint' => $complaint->load(['reporter:id,name', 'room', 'facility']),
            'followups' => DB::table('complaint_followups')->where('complaint_id', $complaint->id)->latest('id')->simplePaginate(20),
            'nextStatus' => array_search($complaint->status, self::PREVIOUS_STATUS, true),
        ]);
    }

    public function followup(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate(['note' => ['required', 'string', 'max:2000']]);
        $this->saveFollowup($complaint, $request->user()->id, $validated['note']);

        return to_route('admin.complaints.show', $complaint)->with('success', 'Tindak lanjut dicatat.');
    }

    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(self::PREVIOUS_STATUS))],
            'status_note' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status keluhan wajib diisi.',
            'status.in' => 'Status keluhan tidak valid.',
        ]);

        $status = $validated['status'];
        $updated = DB::transaction(function () use ($complaint, $request, $status, $validated): int {
            $updated = Complaint::query()->whereKey($complaint->getKey())
                ->where('status', self::PREVIOUS_STATUS[$status])
                ->update(['status' => $status]);

            if ($updated && isset($validated['status_note'])) {
                $this->saveFollowup($complaint, $request->user()->id, $validated['status_note']);
            }

            return $updated;
        });

        $redirect = to_route('admin.complaints.show', $complaint);

        if ($updated === 0) {
            return $redirect->withErrors(['status' => 'Status sudah berubah atau langkah ini belum tersedia.']);
        }

        return $redirect->with('success', 'Status keluhan berhasil diperbarui.');
    }

    private function saveFollowup(Complaint $complaint, int $userId, string $note): void
    {
        DB::table('complaint_followups')->insert([
            'complaint_id' => $complaint->id,
            'user_id' => $userId,
            'note' => $note,
            'created_at' => now(),
        ]);
    }
}
