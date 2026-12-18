<?php

namespace App\Exports;

use App\Models\ExamSession;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapKelasExport implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(private ExamSession $session) {}

    public function collection(): Collection
    {
        return $this->session->attempts()->with(['user', 'submission', 'grade'])->get()->map(function ($a) {
            $g = $a->grade;
            $s = $a->submission;
            return [
                $a->user->name,
                $a->user->npm,
                $a->attendanceLabel(),
                $a->started_at?->format('H:i:s') ?? '-',
                $s ? 'Sudah' : 'Belum',
                $s?->submitted_at?->format('H:i:s') ?? '-',
                $g?->fungsi ?? '-',
                $g?->kode ?? '-',
                $g?->uiux ?? '-',
                $g?->kreatif ?? '-',
                $g ? number_format((float) $g->total, 2) : '-',
                $s?->live_url ?? '-',
                $s?->repo_url ?? '-',
                $g?->student_comment ?? '-', // catatan DOSEN sengaja tidak diekspor ke mahasiswa
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama', 'NPM', 'Kehadiran', 'Jam Mulai', 'Pengumpulan', 'Jam Kirim',
            'Fungsi (45%)', 'Kode (20%)', 'UI/UX (20%)', 'Kreatif (15%)', 'Nilai Akhir',
            'Link Hosting', 'Link Repository', 'Komentar Mahasiswa',
        ];
    }

    public function title(): string
    {
        return 'Rekap '.($this->session->kelas->name ?? 'Kelas');
    }
}
