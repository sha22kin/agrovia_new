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
        if (Schema::hasColumn('users', 'representative')) {
            return;
        }

        // A representative registers farmers for admin approval; the admin sets the flag (users edit page).
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('representative')->default(false)->after('expert');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'representative')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('representative');
            });
        }
    }
};
