<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('inventors');
            $table->string('patent_no')->nullable();
            $table->date('filing_date');
            $table->enum('patent_status', ['Filed', 'Under Examination', 'Published', 'Granted', 'Commercialized'])->default('Filed');
            $table->string('technology')->nullable();
            $table->string('country')->default('Pakistan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patents');
    }
};
