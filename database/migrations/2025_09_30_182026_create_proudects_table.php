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
        Schema::create('proudects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->json('name');
            $table->json('short_description');
            $table->json('description');
            $table->string('slug')->unique();
            $table->decimal('tax', 8, 2);
            $table->tinyInteger('status')->default(0);
            $table->decimal('price', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->unsignedInteger('qty');
            $table->string('image');
            $table->tinyInteger('trend')->default(0);
            $table->string('meta_title');
            $table->string('meta_description');
            $table->string('meta_keywords');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
               Schema::dropIfExists('proudects');
    }
};
