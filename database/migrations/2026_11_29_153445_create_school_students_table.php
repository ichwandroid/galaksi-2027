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
        Schema::create('school_students', function (Blueprint $table): void {
            $table->id();
            $table->string('jenjang', 80)->index();
            $table->string('kelas', 80)->index();
            $table->string('rombel', 80)->index();
            $table->string('nama_lengkap')->index();
            $table->string('nama_orang_tua_1');
            $table->string('nama_orang_tua_2');
            $table->string('email')->nullable();
            $table->string('whatsapp', 32)->nullable();
            $table->timestamps();
            $table->unique(['jenjang', 'kelas', 'rombel', 'nama_lengkap']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_students');
    }
};
