<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $kelasList = $request->user()->taughtClasses()->with('sessions')->get();
        return view('dosen.dashboard', compact('kelasList'));
    }
}
