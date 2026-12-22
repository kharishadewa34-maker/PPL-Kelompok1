<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantComplaintController extends Controller
{
    public function index(Request $request): View
    {
        return view('tenant-complaints.index', [
            'complaints' => $request->user()->complaints()->orderByDesc('id')->simplePaginate(20),
        ]);
    }

    public function create(): View
    {
        return view('tenant-complaints.create');
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $request->user()->complaints()->create($request->validated());

        return to_route('penghuni.complaints.index')->with('success', 'Keluhan berhasil diajukan.');
    }

    public function show(Request $request, int $complaint): View
    {
        return view('tenant-complaints.show', [
            'complaint' => $request->user()->complaints()->findOrFail($complaint),
        ]);
    }
}
