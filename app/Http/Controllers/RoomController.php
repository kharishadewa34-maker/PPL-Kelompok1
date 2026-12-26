<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveRoomRequest;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('rooms.index', [
            'rooms' => Room::query()->withExists(['leases as has_active_lease' => fn (Builder $query) => $query->activeOn(today()->toDateString())])->orderBy('number')->simplePaginate(20),
        ]);
    }

    public function create(): View
    {
        return view('rooms.form', ['room' => null]);
    }

    public function store(SaveRoomRequest $request): RedirectResponse
    {
        Room::query()->create($request->validated());

        return to_route('admin.rooms.index')->with('status', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('rooms.form', ['room' => $room]);
    }

    public function update(SaveRoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return to_route('admin.rooms.index')->with('status', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $redirect = to_route('admin.rooms.index');

        try {
            $room->delete();
        } catch (ForeignKeyConstraintViolationException) {
            return $redirect->withErrors(['delete' => 'Kamar masih terhubung dengan data lain.']);
        }

        return $redirect->with('status', 'Kamar berhasil dihapus.');
    }
}
