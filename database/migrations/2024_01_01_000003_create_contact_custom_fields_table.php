<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_custom_fields', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_id');
            $table->unsignedBigInteger('custom_field_definition_id');
            $table->text('field_value')->nullable();
            $table->timestamps();
            
            $table->foreign('contact_id')->references('id')->on('contacts')->onDelete('cascade');
            $table->foreign('custom_field_definition_id')->references('id')->on('custom_field_definitions')->onDelete('cascade');
        });
        
        Schema::table('contact_custom_fields', function (Blueprint $table) {
            $table->unique(['contact_id', 'custom_field_definition_id'], 'ccf_contact_field_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_custom_fields');
    }
};

