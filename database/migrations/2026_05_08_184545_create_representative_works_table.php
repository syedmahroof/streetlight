<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('representative_works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('representative_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('title_ml')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ml')->nullable();
            $table->enum('category', ['infrastructure', 'welfare', 'education', 'health', 'environment', 'other'])->default('other');
            $table->date('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('representative_works');
    }
};
