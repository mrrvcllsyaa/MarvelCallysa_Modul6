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
        Schema::create('sensorp', function (Blueprint $table) {
            $table->id();
            $table->string('tipe');
            $table->string('deskripsi');
            $table->string('latitude');
            $table->string('longtitude');
            $table->string('alamat');
            $table->string('nilai');
            $table->string('tanggal');
            $table->string('jam');
            $table->string('is_alarm');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor');
    }
};
