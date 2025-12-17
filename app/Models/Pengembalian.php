<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'Peminjaman_id',
        'Tanggal_Kembali',
    ];

    public function pinjam(): BelongsTo
    {
        return $this->belongsTo(Pinjam::class, 'Peminjaman_id');
    }
}
