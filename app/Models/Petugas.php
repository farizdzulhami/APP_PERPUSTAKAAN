<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    use HasFactory;
    protected $fillable = [
        'Nama_Petugas',
        
    ];
    public function pinjams(): BelongsTo
    {
        return $this->belongsTo(Pinjam::class,);
    }
}
