<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('votes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
        $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
        $table->text('digital_signature'); // Tanda tangan RSA (base64)
        $table->string('previous_hash', 64); // SHA-256 suara sebelumnya
        $table->string('current_hash', 64);  // SHA-256 suara saat ini
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
