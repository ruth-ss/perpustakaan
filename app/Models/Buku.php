<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penerbit',
        'dimensi',
        'stock',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
