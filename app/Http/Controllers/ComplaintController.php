<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        return view('complaints.index', [
            'complaints' => Complaint::query()->with('reporter:id,name')->orderByDesc('id')->simplePaginate(20),
        ]);
    }
}
