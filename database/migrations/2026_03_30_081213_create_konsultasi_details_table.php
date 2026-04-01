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
        Schema::create('konsultasi_details', function (Blueprint $table) {
            $table->id('id_konsultasi_detail');
            $table->unsignedBigInteger('id_konsultasi');
            $table->unsignedBigInteger('id_gejala');
            $table->decimal('cf_user', 4, 2);
            $table->timestamps();
            $table->foreign('id_konsultasi')->references('id_konsultasi')->on('konsultasi')->onDelete('cascade');
            $table->foreign('id_gejala')->references('id_gejala')->on('gejala')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsultasi_details');
    }
};
