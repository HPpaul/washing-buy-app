<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->string('license_plate');
            $table->foreignId('vehicle_id')->constrained('vehicles', 'Vehicle_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages', 'Package_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('amount');
            $table->date('payment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
