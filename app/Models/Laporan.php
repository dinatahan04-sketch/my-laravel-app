<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'tb_laporan_kerusakan';
    protected $primaryKey = 'laporan_id';

    protected $fillable = [
        'jalan_id',
        'tanggal_laporan',
        'jenis_kerusakan',
        'tingkat_kerusakan',
        'keterangan',
        'status_laporan',
    ];

    public $timestamps = false;
    
    public function jalan()
    {
        return $this->belongsTo(Jalan::class, 'jalan_id');
    }
}
