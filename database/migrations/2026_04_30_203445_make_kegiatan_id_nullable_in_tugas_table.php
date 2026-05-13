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
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropForeign(['kegiatan_id']);
            $table->foreignId('kegiatan_id')->nullable()->change()->constrained('kegiatan')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropForeign(['kegiatan_id']);
            $table->foreignId('kegiatan_id')->change()->constrained('kegiatan')->cascadeOnDelete();
        });
    }
};
