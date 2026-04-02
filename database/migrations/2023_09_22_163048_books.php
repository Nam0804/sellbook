<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('author', 20)->nullable();

            // Phải là số (unsignedBigInteger) để khớp với bảng Category
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('publish_id')->nullable();

            $table->unsignedInteger('input_price')->nullable();
            $table->unsignedInteger('output_price')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->unsignedInteger('book_pages')->nullable();
            $table->unsignedInteger('weight')->nullable();

            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};