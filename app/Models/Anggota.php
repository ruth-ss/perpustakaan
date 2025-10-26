<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_anggota',
        'nama',
        'tanggal_lahir',
        'email',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
