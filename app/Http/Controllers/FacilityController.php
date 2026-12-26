<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveFacilityRequest;
use App\Models\Facility;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('facilities.index', [
            'facilities' => Facility::query()->orderBy('name')->orderBy('id')->simplePaginate(20),
        ]);
    }

    public function create(): View
    {
        return view('facilities.form', ['facility' => null]);
    }

    public function store(SaveFacilityRequest $request): RedirectResponse
    {
        Facility::query()->create($request->validated());

        return to_route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('facilities.form', ['facility' => $facility]);
    }

    public function update(SaveFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $facility->update($request->validated());

        return to_route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $redirect = to_route('admin.facilities.index');

        try {
            $facility->delete();
        } catch (ForeignKeyConstraintViolationException) {
            return $redirect->withErrors(['delete' => 'Fasilitas masih terhubung dengan data lain.']);
        }

        return $redirect->with('status', 'Fasilitas berhasil dihapus.');
    }
}
