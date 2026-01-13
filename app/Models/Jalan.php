<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jalan extends Model
{
    use HasFactory;

    protected $table = 'tb_jalan';

    protected $primaryKey = 'jalan_id';

    protected $fillable = [
        'nama_jalan',
        'kecamatan',
        'kelurahan',
        'panjang_jalan',
    ];

    public $timestamps = false;
}
