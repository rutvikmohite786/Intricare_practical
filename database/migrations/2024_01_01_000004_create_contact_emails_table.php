<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_emails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_id');
            $table->string('email');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            
            $table->foreign('contact_id')->references('id')->on('contacts')->onDelete('cascade');
        });
        
        DB::statement('CREATE INDEX contact_emails_email_index ON contact_emails (email(191))');
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_emails');
    }
};

