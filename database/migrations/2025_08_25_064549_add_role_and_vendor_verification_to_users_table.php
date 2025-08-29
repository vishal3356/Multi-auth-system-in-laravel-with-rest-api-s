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
            // Role: 1 = User, 2 = Vendor (example setup, adjust as you need)
            $table->tinyInteger('role')->default(1)->after('password');

            // Vendor verification status: pending, verified, rejected
            $table->enum('vendor_verification', ['pending', 'verified', 'rejected'])
                  ->default('pending')
                  ->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'vendor_verification']);
        });
    }
};