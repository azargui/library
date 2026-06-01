<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');               // created | updated | deleted
            $table->unsignedBigInteger('book_id')->nullable();
            $table->string('book_designation');
            $table->string('ip_address');
            $table->string('origin');               // web | api
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_logs');
    }
};
