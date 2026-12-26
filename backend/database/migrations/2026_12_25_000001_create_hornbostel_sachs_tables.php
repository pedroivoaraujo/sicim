<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hornbostel_sachs_levels', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('hornbostel_sachs_levels')
                ->restrictOnDelete();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->text('description');
            $table->unsignedInteger('depth')->default(1);
            $table->timestamps();

            $table->index(['parent_id', 'code']);
        });

        Schema::create('hornbostel_sachs_suffixes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('level_id')
                ->nullable()
                ->constrained('hornbostel_sachs_levels')
                ->cascadeOnDelete();
            $table->string('code', 32);
            $table->string('name');
            $table->text('description');
            $table->timestamps();

            $table->unique(['level_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hornbostel_sachs_suffixes');
        Schema::dropIfExists('hornbostel_sachs_levels');
    }
};
