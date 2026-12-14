<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'complaint' => $complaint->load('reporter:id,name'),
            'nextStatus' => array_search($complaint->status, self::PREVIOUS_STATUS, true),
        ]);
    }

    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(self::PREVIOUS_STATUS))],
        ], [
            'status.required' => 'Status keluhan wajib diisi.',
            'status.in' => 'Status keluhan tidak valid.',
        ]);

        $status = $validated['status'];
        $updated = Complaint::query()->whereKey($complaint->getKey())
            ->where('status', self::PREVIOUS_STATUS[$status])
            ->update(['status' => $status]);

        $redirect = to_route('admin.complaints.show', $complaint);

        if ($updated === 0) {
            return $redirect->withErrors(['status' => 'Status sudah berubah atau langkah ini belum tersedia.']);
        }

        return $redirect->with('success', 'Status keluhan berhasil diperbarui.');
    }
}
