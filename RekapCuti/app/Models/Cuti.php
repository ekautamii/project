<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuti extends Model
{
    use HasFactory;
    protected $table = 'cutis';
    protected $fillable = [
        'nip',
        'nama',
        'unit_kerja',
        'opd',
        'tanggal_awal',
        'tanggal_akhir',
        'lama_cuti',
        'jenis_cuti',
        'pangkat',
        'file',
        'bulan',
    ];

    // Menambahkan relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
