<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTenantRequest;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        return view('tenants.index', [
            'tenants' => Tenant::query()->with(['leases' => fn (HasMany $query) => $query->activeOn(today()->toDateString())->with('room')])->orderBy('name')->orderBy('id')->simplePaginate(20, ['id', 'name', 'contact']),
        ]);
    }

    public function create(): View
    {
        return view('tenants.form', ['tenant' => null]);
    }

    public function store(SaveTenantRequest $request): RedirectResponse
    {
        Tenant::create($request->validated());

        return to_route('admin.tenants.index')->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function edit(Tenant $tenant): View
    {
        return view('tenants.form', ['tenant' => $tenant]);
    }

    public function update(SaveTenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $tenant->update($request->validated());

        return to_route('admin.tenants.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $redirect = to_route('admin.tenants.index');

        if ($tenant->user_id !== null) {
            return $redirect->withErrors(['delete' => 'Penghuni masih terhubung dengan akun.']);
        }

        try {
            $tenant->delete();
        } catch (ForeignKeyConstraintViolationException) {
            return $redirect->withErrors(['delete' => 'Penghuni masih terhubung dengan data lain.']);
        }

        return $redirect->with('success', 'Penghuni berhasil dihapus.');
    }
}
