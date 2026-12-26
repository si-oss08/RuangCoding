<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $events = $request->user()->organizedEvents()
            ->withCount([
                'activeRegistrations as participants_count',
                'registrations as checked_in_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
                'registrations as submissions_count' => fn ($q) => $q->whereHas('submission'),
            ])
            ->orderByDesc('starts_at')
            ->get();

        return view('penyelenggara.dashboard', compact('events'));
    }
}
