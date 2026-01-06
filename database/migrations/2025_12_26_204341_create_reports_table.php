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
        Schema::create('reports', function (Blueprint $table) {
    $table->id();

    // Warga yang membuat laporan
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

    // Data laporan (sesuai requirement: lokasi, jenis sampah, deskripsi, foto)
    $table->string('location_address');                 // alamat/lokasi teks
    $table->decimal('latitude', 10, 7)->nullable();     // optional (map)
    $table->decimal('longitude', 10, 7)->nullable();    // optional (map)

    $table->enum('waste_type', [
        'organik', 'anorganik', 'plastik', 'kertas', 'kaca', 'logam', 'elektronik', 'campuran'
    ]);

    $table->text('description')->nullable();
    $table->string('photo_path')->nullable();           // path foto upload (nanti)

    // Status sesuai konsep: Pending/Dijadwalkan/Selesai
    $table->enum('status', ['pending', 'scheduled', 'completed'])->default('pending');

    // Untuk use case admin "menandai laporan sudah dilihat"
    $table->timestamp('viewed_at')->nullable();

    $table->timestamps();

    $table->index(['status', 'created_at']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
