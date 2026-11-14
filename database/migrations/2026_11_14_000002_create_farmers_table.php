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
        if (Schema::hasTable('farmers')) {
            return;
        }

        // Farmers a representative registers in the field; the admin approves each profile.
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('representative_id')->index()->comment('the user who registered the farmer');
            $table->string('name', 100);
            $table->string('phone', 20)->unique();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 10)->nullable();
            $table->bigInteger('district_id')->nullable()->comment('countries, type 3');
            $table->bigInteger('upazila_id')->nullable()->comment('countries, type 4');
            $table->string('union_name', 100)->nullable();
            $table->string('village', 100)->nullable();
            $table->decimal('land_holding', 10, 2)->nullable()->comment('in decimal');
            $table->string('farming_type', 40)->nullable();
            $table->string('status', 10)->default('pending')->index()->comment('pending, approved, rejected, changes');
            $table->text('review_note')->nullable()->comment('the admin\'s reason for a rejection or the changes asked for');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
