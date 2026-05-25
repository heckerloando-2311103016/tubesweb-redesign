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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug');
            $table->string('icon');

            $table->softDeletes(); // membuat kolom deleted_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tambahkan dropSoftDeletes sebelum drop tabel
        Schema::table('categories', function (Blueprint $table) {
            $table->dropSoftDeletes(); // menghapus kolom deleted_at
        });

        Schema::dropIfExists('categories');
    }
};
