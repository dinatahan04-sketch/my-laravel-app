<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perbaikan extends Model
{
    use HasFactory;

    protected $table = 'tb_perbaikan_jalan';
    protected $primaryKey = 'perbaikan_id';

    protected $fillable = [
        'laporan_id',
        'tanggal_perbaikan',
        'metode_perbaikan',
        'biaya_perbaikan',
        'keterangan',
        'status_perbaikan',
    ];

    public $timestamps = false;
    
    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }
}