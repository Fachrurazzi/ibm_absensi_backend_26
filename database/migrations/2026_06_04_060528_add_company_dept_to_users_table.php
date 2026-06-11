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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->after('id')->constrained('companies')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('position_id')->constrained('departments')->nullOnDelete();

            // image_url dan face_embedding
            $table->string('image_url')->nullable()->after('department_id');
            $table->text('face_embedding')->nullable()->after('image_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Wajib drop foreign key-nya terlebih dahulu agar tidak mengunci tabel
            $table->dropForeign(['company_id']);
            $table->dropForeign(['department_id']);

            // 2. Baru kemudian hapus semua kolom yang telah dibuat di method up()
            $table->dropColumn([
                'company_id',
                'department_id',
                'image_url',
                'face_embedding'
            ]);
        });
    }
};
