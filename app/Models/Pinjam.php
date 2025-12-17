<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; 

class Pinjam extends Model
{
    use HasFactory;

    protected $fillable = [
        'ID_Anggota',
        'ID_Buku',
        'Tanggal_Pinjam',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'ID_Anggota');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'ID_Buku');
    }
}
