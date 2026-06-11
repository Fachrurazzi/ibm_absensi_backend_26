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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            // Mengikat data absen ke user/karyawan
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Kunci data cabang perusahaan/lokasi tempat dia melakukan absen saat itu
            $table->foreignId('company_id')->nullable()->constrained('companies')->onDelete('set null');

            $table->date('date'); // Tanggal absensi (Y-M-D)

            // Parameter Absen Masuk (Clock In)
            $table->time('time_in');
            $table->string('latlon_in');
            $table->string('image_in')->nullable(); // Foto bukti selfie masuk

            // Parameter Absen Pulang (Clock Out) - Default Null karena diisi belakangan saat pulang
            $table->time('time_out')->nullable();
            $table->string('latlon_out')->nullable();
            $table->string('image_out')->nullable(); // Foto bukti selfie pulang

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key secara eksplisit demi keamanan database sebelum drop tabel
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['company_id']);
        });

        Schema::dropIfExists('attendances');
    }
};
