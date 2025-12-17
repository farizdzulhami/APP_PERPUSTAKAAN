<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
    protected $fillable = [
        'Nama',
        'Alamat',
        'No_Telepon',
    ];
    public function pinjams(): BelongsTo
    {
        return $this->belongsTo(Pinjam::class, 'Peminjaman_id');
    }
}
