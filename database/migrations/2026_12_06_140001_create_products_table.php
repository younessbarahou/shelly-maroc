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
            $table->string('category', 40)->index();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('sku')->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('tags')->nullable();
            $table->json('specs')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
