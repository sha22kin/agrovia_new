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
        if (Schema::hasTable('farmer_submissions')) {
            return;
        }

        // Every time a representative sends a farmer profile (new or changed) for the admin to review.
        Schema::create('farmer_submissions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('farmer_id')->index();
            $table->bigInteger('representative_id')->index();
            $table->string('type', 10)->default('new')->comment('new, update');
            $table->json('data')->nullable()->comment('the profile as it was sent');
            $table->string('status', 10)->default('pending')->index()->comment('pending, approved, rejected, changes');
            $table->text('review_note')->nullable();
            $table->bigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmer_submissions');
    }
};
