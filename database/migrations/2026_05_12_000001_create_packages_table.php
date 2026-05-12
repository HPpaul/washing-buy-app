<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id('Package_id');
            $table->string('Package_name')->unique();
            $table->unsignedInteger('fee_charged');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
