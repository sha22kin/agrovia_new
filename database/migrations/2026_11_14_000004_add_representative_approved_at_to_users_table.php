<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('users', 'representative_approved_at')) {
            return;
        }

        // People can sign up as representatives themselves; they work only after the admin approves them.
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('representative_approved_at')->nullable()->after('representative');
        });

        // Representatives the admin made before this column existed are approved already.
        DB::table('users')->where('representative', 1)->update(['representative_approved_at' => now()]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'representative_approved_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('representative_approved_at');
            });
        }
    }
};
