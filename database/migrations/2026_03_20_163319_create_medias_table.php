<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medias', function (Blueprint $table) {
            $table->id(); // Khóa chính tự tăng

            // Các cột dựa theo Model của bạn
            $table->string('file_name');
            $table->unsignedBigInteger('foreign_id')->nullable();
            $table->string('file_size')->nullable();
            $table->string('file_type')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};