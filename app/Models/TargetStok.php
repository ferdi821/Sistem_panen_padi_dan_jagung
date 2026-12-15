<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetStok extends Model
{
    use HasFactory;

    protected $table = 'target_stoks';

    protected $fillable = [
        'provinsi_id',
        'benih_id',
        'kelas_benih',
        'tahun',
        'target_produksi',
        'target_stok',
        'user_id',
    ];

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function benih()
    {
        return $this->belongsTo(Benih::class, 'benih_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}