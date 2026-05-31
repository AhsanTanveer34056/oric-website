<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('founder');
            $table->string('focus');
            $table->enum('status', ['Incubated', 'Graduated', 'Alumni'])->default('Incubated');
            $table->enum('funding_stage', ['Pre-seed', 'Seed', 'Series A', 'Series B', 'Bootstrapped'])->default('Pre-seed');
            $table->text('description')->nullable();
            $table->string('website')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startups');
    }
};