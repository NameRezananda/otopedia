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
        // database/migrations/xxxx_xx_xx_xxxxxx_create_brands_table.php
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();         // Nama brand unik
            $table->string('slug')->unique();         // slug untuk URL
            $table->string('country')->nullable();    // Negara asal
            $table->string('logo_path')->nullable();  // path logo
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
