<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveLeaseRequest;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LeaseController extends Controller
{
    public function index(Tenant $tenant): View
    {
        return view('leases.index', [
            'tenant' => $tenant,
            'leases' => $tenant->leases()->with('room')->orderByDesc('starts_on')->orderByDesc('id')->simplePaginate(20),
        ]);
    }

    public function create(Tenant $tenant): View
    {
        return $this->form($tenant);
    }

    public function store(SaveLeaseRequest $request, Tenant $tenant): RedirectResponse
    {
        $this->save($request, $tenant);

        return to_route('admin.tenants.leases.index', $tenant)->with('success', 'Masa sewa berhasil ditambahkan.');
    }

    public function edit(Tenant $tenant, Lease $lease): View
    {
        return $this->form($tenant, $lease);
    }

    public function update(SaveLeaseRequest $request, Tenant $tenant, Lease $lease): RedirectResponse
    {
        $this->save($request, $tenant, $lease);

        return to_route('admin.tenants.leases.index', $tenant)->with('success', 'Masa sewa berhasil diperbarui.');
    }

    private function form(Tenant $tenant, ?Lease $lease = null): View
    {
        return view('leases.form', [
            'tenant' => $tenant,
            'lease' => $lease,
            'rooms' => Room::query()->orderBy('number')->get(['id', 'number', 'monthly_rate', 'is_available']),
        ]);
    }

    private function save(SaveLeaseRequest $request, Tenant $tenant, ?Lease $lease = null): void
    {
        $data = $request->validated();

        DB::transaction(function () use ($tenant, $lease, $data): void {
            $tenant = Tenant::query()->lockForUpdate()->findOrFail($tenant->id);
            if ($lease) {
                $lease = $tenant->leases()->lockForUpdate()->findOrFail($lease->id);
                if ($lease->room_id !== (int) $data['room_id'] && $lease->bills()->exists()) {
                    throw ValidationException::withMessages(['room_id' => 'Kamar tidak dapat diganti karena masa sewa sudah memiliki tagihan.']);
                }

                $firstMonth = Carbon::parse($data['starts_on'])->startOfMonth()->toDateString();
                $lastMonth = Carbon::parse($data['ends_on'])->startOfMonth()->toDateString();
                if ($lease->bills()->where(fn ($query) => $query->whereDate('period', '<', $firstMonth)->orWhereDate('period', '>', $lastMonth))->exists()) {
                    throw ValidationException::withMessages(['starts_on' => 'Periode baru harus tetap mencakup bulan tagihan yang sudah tercatat.']);
                }
            }
            $room = Room::query()->lockForUpdate()->findOrFail($data['room_id']);

            if (! $room->is_available && $lease?->room_id !== $room->id) {
                throw ValidationException::withMessages(['room_id' => 'Kamar sedang tidak tersedia.']);
            }

            $conflicts = Lease::query()->overlapping($data['starts_on'], $data['ends_on']);
            if ($lease) {
                $conflicts->whereKeyNot($lease->id);
            }

            if ((clone $conflicts)->where('tenant_id', $tenant->id)->exists()) {
                throw ValidationException::withMessages(['starts_on' => 'Penghuni sudah memiliki masa sewa pada periode ini.']);
            }

            if ($conflicts->where('room_id', $room->id)->exists()) {
                throw ValidationException::withMessages(['room_id' => 'Kamar sudah ditempati pada periode ini.']);
            }

            $data['monthly_rate'] = $lease?->room_id === $room->id ? $lease->monthly_rate : $room->monthly_rate;

            if ($lease) {
                $lease->update($data);
            } else {
                $tenant->leases()->create($data);
            }
        }, attempts: 3);
    }
}
