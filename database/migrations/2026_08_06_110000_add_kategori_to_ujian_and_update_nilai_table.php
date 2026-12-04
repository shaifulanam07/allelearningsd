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
        // 1. Add kategori to ujian table
        Schema::table('ujian', function (Blueprint $table) {
            $table->enum('kategori', ['tugas', 'uts', 'uas'])->default('tugas')->after('status');
        });

        // 2. Add columns to nilai table and make existing ones nullable
        Schema::table('nilai', function (Blueprint $table) {
            $table->foreignId('ujian_id')->nullable()->after('kelas_id')->constrained('ujian')->nullOnDelete();
            $table->enum('kategori', ['tugas', 'uts', 'uas'])->nullable()->after('ujian_id');
            $table->integer('nilai')->nullable()->after('kategori');

            // Make original columns nullable for backwards compatibility
            $table->integer('tugas')->nullable()->change();
            $table->integer('uts')->nullable()->change();
            $table->integer('uas')->nullable()->change();
            $table->decimal('nilai_akhir', 5, 2)->nullable()->change();
            $table->string('grade', 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilai', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ujian_id');
            $table->dropColumn(['kategori', 'nilai']);
        });

        Schema::table('ujian', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
