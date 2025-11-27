<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'jenisKelamin', 'alamat', 'email', 'noHp'];

    // Relasi one-to-one ke Skor
    public function skor()
    {
        return $this->hasOne(Skor::class);
    }
}
