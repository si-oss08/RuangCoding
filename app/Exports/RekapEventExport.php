<?php

namespace App\Exports;

use App\Models\Event;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapEventExport implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(private Event $event) {}

    public function collection(): Collection
    {
        return $this->event->registrations()
            ->where('status', 'confirmed')
            ->with(['user', 'submission', 'score'])
            ->orderBy('registered_at')
            ->get()
            ->map(function ($r) {
                $s = $r->submission;
                $sc = $r->score;

                return [
                    $r->user->name,
                    $r->user->npm ?? '-',
                    $r->user->email ?? '-',
                    $r->ticket_code,
                    $r->statusLabel(),
                    $r->attendanceLabel(),
                    $r->checked_in_at?->format('d/m/Y H:i') ?? '-',
                    $r->attendance_verified_at ? 'Terverifikasi' : 'Belum',
                    $s ? 'Sudah' : 'Belum',
                    $s?->title ?? '-',
                    $s?->live_url ?? '-',
                    $s?->repo_url ?? '-',
                    $sc?->innovation ?? '-',
                    $sc?->functionality ?? '-',
                    $sc?->code_quality ?? '-',
                    $sc?->presentation ?? '-',
                    $sc ? number_format((float) $sc->total, 2) : '-',
                    $sc?->participant_feedback ?? '-', // catatan PRIVAT juri tidak diekspor
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama', 'NPM / ID', 'Email', 'Kode Tiket', 'Status Pendaftaran', 'Kehadiran',
            'Waktu Check-in', 'Verifikasi', 'Pengumpulan Karya', 'Judul Karya',
            'Link Demo', 'Link Repository', 'Inovasi (25%)', 'Fungsionalitas (35%)',
            'Kualitas Kode (20%)', 'Presentasi (20%)', 'Skor Akhir', 'Umpan Balik Peserta',
        ];
    }

    public function title(): string
    {
        return 'Rekap '.$this->event->title;
    }
}
