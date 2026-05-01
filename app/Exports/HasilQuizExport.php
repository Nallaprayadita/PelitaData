<?php

namespace App\Exports;

use App\Models\HasilQuiz;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HasilQuizExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return HasilQuiz::with(['user','materi'])->get()->map(function ($item, $i) {
            return [
                'No'       => $i + 1,
                'Nama'     => $item->user->name ?? '-',
                'Materi'   => $item->materi->judul ?? '-',
                'Nilai'    => $item->nilai,
                'Status'   => $item->nilai >= 75 ? 'Lulus' : 'Tidak Lulus',
                'Tanggal'  => $item->created_at->format('d-m-Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Materi',
            'Nilai',
            'Status',
            'Tanggal'
        ];
    }
}