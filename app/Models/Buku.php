<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    protected $fillable = [
        'Judul',
        'Pengarang',
        'Tahun_Terbit',
    ];
    public function pinjams(): BelongsTo
    {
        return $this->belongsTo(Pinjam::class);
    }
}
