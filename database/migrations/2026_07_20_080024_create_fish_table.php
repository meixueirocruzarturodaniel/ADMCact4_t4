<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fish', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('species');
            $table->string('water_type');
            $table->integer('size_cm');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fish');
    }
};