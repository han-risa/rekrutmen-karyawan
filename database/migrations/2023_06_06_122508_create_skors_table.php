<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('skors', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('kandidat_id')->constrained('kandidats')->onDelete('cascade'); // Foreign key ke kandidats
            $table->integer('lama_kerja');
            $table->integer('prestasi_kerja');
            $table->integer('pendidikan');
            $table->integer('usia');
            $table->integer('wawancara');
            $table->integer('sikap_perilaku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skors');
    }
};
