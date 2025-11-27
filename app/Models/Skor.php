<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skor extends Model
{
    use HasFactory;

    protected $fillable = ['kandidat_id', 'lama_kerja', 'prestasi_kerja', 'pendidikan', 'usia', 'wawancara', 'sikap_perilaku'];

    // Relasi inverse one-to-one ke Kandidat
    public function kandidat()
    {
        return $this->belongsTo(Kandidat::class);
    }
}
