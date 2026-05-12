<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id('Vehicle_id');
            $table->string('license_plate')->unique();
            $table->string('vehicle_type');
            $table->string('vehicle_size');
            $table->string('owner_name');
            $table->string('owner_phone');
            $table->foreignId('package_id')->constrained('packages', 'Package_id')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
