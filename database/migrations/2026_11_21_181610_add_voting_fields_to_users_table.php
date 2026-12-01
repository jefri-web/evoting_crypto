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
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['admin', 'voter'])->default('voter')->after('email');
        $table->text('public_key')->nullable()->after('password');
        $table->boolean('has_voted')->default(false)->after('public_key');
    });
    }

    public function down(): void
    {
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'public_key', 'has_voted']);
    });
    }
};
