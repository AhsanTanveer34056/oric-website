<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('authors');
            $table->text('abstract')->nullable();
            $table->string('journal')->nullable();
            $table->string('doi')->nullable();
            $table->integer('year');
            $table->string('category')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', ['published', 'pending', 'rejected'])->default('published');
            $table->integer('citations')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
