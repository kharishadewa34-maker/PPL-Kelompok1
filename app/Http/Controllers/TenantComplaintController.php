<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintRequest;
use App\Models\Facility;
use App\Models\Lease;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TenantComplaintController extends Controller
{
    public function index(Request $request): View
    {
        return view('tenant-complaints.index', [
            'complaints' => $request->user()->complaints()->orderByDesc('id')->simplePaginate(20),
        ]);
    }

    public function create(Request $request): View
    {
        return view('tenant-complaints.create', [
            'rooms' => $this->leasedRooms($request->user())->orderBy('number')->get(),
            'facilities' => Facility::orderBy('name')->get(),
        ]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        if ($request->filled('room_id') && ! $this->leasedRooms($request->user())->whereKey($request->integer('room_id'))->exists()) {
            throw ValidationException::withMessages(['room_id' => 'Pilih kamar dari masa sewa aktifmu.']);
        }

        $request->user()->complaints()->create($request->validated());

        return to_route('penghuni.complaints.index')->with('success', 'Keluhan berhasil diajukan.');
    }

    public function show(Request $request, int $complaint): View
    {
        $record = $request->user()->complaints()->with(['room', 'facility'])->findOrFail($complaint);

        return view('tenant-complaints.show', [
            'complaint' => $record,
            'followups' => DB::table('complaint_followups')->where('complaint_id', $record->id)->latest('id')->simplePaginate(20),
        ]);
    }

    private function leasedRooms(User $user): Builder
    {
        return Room::whereIn('id', Lease::query()->select('room_id')->activeOn(today()->toDateString())
            ->whereHas('tenant', fn (Builder $tenant) => $tenant->where('user_id', $user->id)));
    }
}
