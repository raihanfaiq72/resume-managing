<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recruitment_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('cv_batches')->cascadeOnDelete();
            $table->string('name');
            $table->string('color', 7)->default('#6b7280');
            $table->integer('position')->default(0);
            $table->timestamps();
        });

        Schema::table('cvs', function (Blueprint $table) {
            $table->foreignId('stage_id')->nullable()->constrained('recruitment_stages')->nullOnDelete();
            $table->integer('stage_order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('cvs', function (Blueprint $table) {
            $table->dropForeign(['stage_id']);
            $table->dropColumn(['stage_id', 'stage_order']);
        });

        Schema::dropIfExists('recruitment_stages');
    }
};
