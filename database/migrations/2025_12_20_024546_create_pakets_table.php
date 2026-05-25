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
        Schema::create('pakets', function (Blueprint $table) {

            $table->id();

            $table->string('name');
            $table->string('slug');
            $table->string('thumbnail');
            $table->text('about');
            $table->unsignedBigInteger('price');
            $table->boolean('is_popular');

            // perbaikan: constrained()
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // untuk menghapus softDeletes dan foreign key sebelum drop table
        Schema::table('pakets', function (Blueprint $table) {
            // drop foreign key
            $table->dropForeign(['category_id']);

            // drop soft deletes column
            $table->dropSoftDeletes();
        });

        Schema::dropIfExists('pakets');
    }
};

