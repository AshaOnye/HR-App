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
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'activation_token')) {
                $table->string('activation_token')->nullable()->after('activation_email');
            }
    
            if (!Schema::hasColumn('employees', 'is_activated')) {
                $table->boolean('is_activated')->default(false)->after('activation_token');
            }
    
            if (!Schema::hasColumn('employees', 'password')) {
                $table->string('password')->nullable()->after('is_activated');
            }
    
            if (!Schema::hasColumn('employees', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('password');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['activation_token', 'is_activated', 'password', 'email_verified_at']);
        });
    }
};
