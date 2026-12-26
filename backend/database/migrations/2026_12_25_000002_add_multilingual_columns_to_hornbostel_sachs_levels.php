<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hornbostel_sachs_levels', function (Blueprint $table): void {
            $table->string('name_en')->nullable()->after('description');
            $table->text('description_en')->nullable()->after('name_en');
            $table->string('name_es')->nullable()->after('description_en');
            $table->text('description_es')->nullable()->after('name_es');
        });
    }

    public function down(): void
    {
        Schema::table('hornbostel_sachs_levels', function (Blueprint $table): void {
            $table->dropColumn(['name_en', 'description_en', 'name_es', 'description_es']);
        });
    }
};
