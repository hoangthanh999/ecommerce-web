<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id('id');
            $table->string('brandname', 100);
            $table->string('image', 500)->nullable();
            $table->string('description', 300);

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
