<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->foreignId('hari_id')->nullable()->constrained('haris')->onDelete('cascade');
            $table->foreignId('pekerjaan_id')->nullable()->constrained('pekerjaans')->onDelete('cascade');
        });

        Schema::dropIfExists('jadwalpikets');
    }

    public function down(): void
    {
        Schema::create('jadwalpikets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained();
            $table->foreignId('hari_id')->constrained();
            $table->timestamps();
        });

        Schema::table('siswas', function (Blueprint $table) {
            $table->dropForeign(['hari_id']);
            $table->dropColumn('hari_id');
            $table->dropForeign(['pekerjaan_id']);
            $table->dropColumn('pekerjaan_id');
        });
    }
};
