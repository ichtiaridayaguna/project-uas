<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanSantunan extends Model
{
    protected $table = 'laporan_santunan';

    protected $fillable = [
        'tanggal',
        'dana_masuk',
        'dana_keluar',
        'penerima',
        'status'
    ];
}
