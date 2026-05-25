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
        Schema::create('paket_photos', function (Blueprint $table) {
            $table->id();

            $table->string('photo');

            // perbaikan: foreignId()
            $table->foreignId('paket_id')->constrained()->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paket_photos', function (Blueprint $table) {
            // drop foreign key dulu agar bisa drop table
            $table->dropForeign(['paket_id']);

            // drop softDeletes column
            $table->dropSoftDeletes();
        });

        Schema::dropIfExists('paket_photos');
    }
};
