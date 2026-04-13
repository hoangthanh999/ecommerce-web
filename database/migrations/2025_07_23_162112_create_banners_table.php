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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();               // Tiêu đề chính
            $table->string('subtitle')->nullable();            // Tiêu đề phụ
            $table->string('image');                           // Đường dẫn ảnh
            $table->string('link')->nullable();                // Link khi click
            $table->enum('position', ['home_top', 'home_bottom', 'sidebar'])->default('home_top');
            $table->integer('order')->default(0);              // Sắp xếp
            $table->boolean('is_active')->default(true);       // Kích hoạt
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
