<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('executions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiscal_year_id')->constrained('fiscal_years')->restrictOnDelete();
            $table->string('location', 150);
            $table->unsignedSmallInteger('location_batch')->nullable();
            $table->string('region', 20)->nullable();
            $table->string('delivery_mode', 20);
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->string('plan_status', 20);
            $table->string('return_note', 1000)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['starts_on', 'ends_on']);
        });

        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('execution_id')->constrained('executions')->restrictOnDelete();
            $table->foreignId('academy_id')->constrained('academies')->restrictOnDelete();
            $table->string('theme', 200);
            $table->string('level', 20);
            $table->unsignedSmallInteger('batch')->nullable();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->unsignedInteger('target_participants')->nullable();
            $table->unsignedSmallInteger('training_hours')->nullable();
            $table->string('syllabus_url', 500)->nullable();
            $table->string('method', 20);
            $table->string('audience', 20);
            $table->string('zoning', 20);
            $table->string('selection_flow', 40);
            $table->boolean('has_mid_test')->default(false);
            $table->boolean('hours_in_syllabus')->default(true);
            $table->string('certification', 20);
            $table->string('certification_body', 150)->nullable();
            $table->boolean('certificate_shows_score')->default(false);
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
        Schema::dropIfExists('executions');
    }
};
