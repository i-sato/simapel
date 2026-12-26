<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->unique()->constrained('trainings')->cascadeOnDelete();
            $table->boolean('totals_only')->default(false);

            foreach (['registered', 'accepted', 'onboarded', 'passed'] as $stage) {
                $table->unsignedInteger("{$stage}_male")->nullable();
                $table->unsignedInteger("{$stage}_female")->nullable();
                $table->unsignedInteger("{$stage}_total")->nullable();
            }

            $table->unsignedInteger('certified')->nullable();
            $table->unsignedInteger('competent')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('performance_indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiscal_year_id')->constrained('fiscal_years')->restrictOnDelete();
            $table->foreignId('academy_id')->nullable()->constrained('academies')->restrictOnDelete();
            $table->string('name', 300);
            $table->string('unit', 20);
            $table->decimal('target', 12, 2)->nullable();
            $table->decimal('realization', 12, 2)->nullable();
            $table->date('data_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_indicators');
        Schema::dropIfExists('training_results');
    }
};
