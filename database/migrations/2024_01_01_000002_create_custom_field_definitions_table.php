<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_field_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('field_name');
            $table->string('field_type')->default('text');
            $table->text('field_options')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        
        DB::statement('CREATE UNIQUE INDEX custom_field_definitions_field_name_unique ON custom_field_definitions (field_name(191))');
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_field_definitions');
    }
};

