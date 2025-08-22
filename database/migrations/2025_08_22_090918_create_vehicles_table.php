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
        // ...create_vehicles_table.php
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('vehicle_categories')->nullOnDelete();
            $table->foreignId('body_type_id')->nullable()->constrained('body_types')->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();

            $table->unsignedSmallInteger('year_start')->nullable();
            $table->unsignedSmallInteger('year_end')->nullable();
            $table->unsignedInteger('price_min')->nullable();
            $table->unsignedInteger('price_max')->nullable();

            $table->unsignedInteger('engine_cc')->nullable();
            $table->unsignedTinyInteger('engine_cylinders')->nullable();
            $table->unsignedSmallInteger('horsepower')->nullable();
            $table->unsignedSmallInteger('torque_nm')->nullable();

            $table->string('transmission')->nullable();   // AT / MT / CVT / DCT
            $table->string('drivetrain')->nullable();     // FWD/RWD/AWD/4WD
            $table->string('fuel_type')->nullable();      // Petrol/Diesel/Hybrid/EV
            $table->unsignedTinyInteger('seats')->nullable();

            $table->json('dimensions_mm')->nullable();    // {length,width,height,wheelbase}
            $table->unsignedSmallInteger('weight_kg')->nullable();

            $table->json('extra_specs')->nullable();      // spesifikasi tambahan bebas
            $table->string('thumbnail_path')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
