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
        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nomor_surat');
            $table->string('tanggal_masuk');
            $table->string('jam_masuk');
            $table->string('tanggal_surat');
            $table->string('perihal');
            $table->boolean('is_undangan')->default(false);
            $table->string('tanggal_acara')->nullable();
            $table->string('jam_acara')->nullable();
            $table->string('tempat_acara')->nullable();
            $table->enum('status',['menunggu','disposisi','proses','selesai'])->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
