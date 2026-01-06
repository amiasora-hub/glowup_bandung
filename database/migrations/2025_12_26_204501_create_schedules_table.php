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
        Schema::create('schedules', function (Blueprint $table) {
    $table->id();

    // 1 laporan = 1 jadwal (hasOne). Kita enforce pakai unique()
    $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete()->unique();

    // Petugas yang ditugaskan (role petugas)
    $table->foreignId('officer_id')->constrained('users')->cascadeOnDelete();

    // Jadwal pengangkutan (tanggal, waktu, lokasi) sesuai requirement
    $table->date('pickup_date');
    $table->time('pickup_time');
    $table->string('pickup_location'); // bisa sama dengan report, tapi disimpan sendiri untuk fleksibilitas

    $table->enum('status', ['scheduled', 'completed'])->default('scheduled');

    $table->timestamps();

    $table->index(['pickup_date', 'status']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
