<?php

namespace App\Exports;

use App\Models\Cuti;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CutiExport implements FromCollection, WithHeadings
{
    /**
     * Mengambil data dari model Cuti untuk diexport.
     */
    public function collection()
    {
        return Cuti::select('nip', 'nama', 'unit_kerja', 'opd', 'tanggal_awal', 'tanggal_akhir', 'lama_cuti', 'jenis_cuti', 'pangkat', 'file', 'bulan')->get();
    }

    /**
     * Menentukan judul kolom pada Excel.
     */
    public function headings(): array
    {
        return [
            'NIP',
            'Nama',
            'Unit Kerja',
            'OPD',
            'Tanggal Awal Cuti',
            'Tanggal Akhir Cuti',
            'Lama Cuti',
            'Jenis Cuti',
            'Pangkat',
            'SK Cuti',
            'Bulan'
        ];
    }
}