<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTenantAccountRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TenantAccountController extends Controller
{
    public function create(Tenant $tenant): View
    {
        return view('tenants.account', ['tenant' => $tenant->load('user')]);
    }

    public function store(StoreTenantAccountRequest $request, Tenant $tenant): RedirectResponse
    {
        try {
            DB::transaction(function () use ($tenant, $request): void {
                $profile = Tenant::query()->lockForUpdate()->findOrFail($tenant->id);

                if ($profile->user_id !== null) {
                    throw ValidationException::withMessages(['email' => 'Penghuni ini sudah memiliki akun.']);
                }

                $account = new User(['name' => $profile->name, ...$request->validated()]);
                $account->role = 'penghuni';
                $account->save();

                $profile->user()->associate($account);
                $profile->save();
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Email sudah digunakan.']);
        }

        return to_route('admin.tenants.account.create', $tenant)->with('success', 'Akun penghuni berhasil dibuat.');
    }
}
