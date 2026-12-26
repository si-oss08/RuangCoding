<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Exports\RekapEventExport;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function export(Event $event): BinaryFileResponse
    {
        Gate::authorize('export', $event);

        $name = 'Rekap-Event-'.Str::slug($event->title).'-'.$event->id.'.xlsx';

        return Excel::download(new RekapEventExport($event), $name);
    }
}
