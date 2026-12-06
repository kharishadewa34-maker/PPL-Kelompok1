<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        return view('tenants.index', [
            'tenants' => Tenant::query()->orderBy('name')->orderBy('id')->simplePaginate(20, ['id', 'name', 'contact']),
        ]);
    }
}
