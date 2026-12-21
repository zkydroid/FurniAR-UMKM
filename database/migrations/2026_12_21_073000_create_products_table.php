<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('umkm_name');
            $table->string('whatsapp_number');
            $table->decimal('price', 12, 2);
            $table->string('dimensions');
            $table->text('description')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('model_glb_path');
            $table->string('model_usdz_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
