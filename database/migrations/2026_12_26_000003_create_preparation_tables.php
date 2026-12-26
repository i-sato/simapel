<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('executions', function (Blueprint $table) {
            $table->string('training_venue', 150)->nullable();
            $table->string('opening_venue', 150)->nullable();
            $table->unsignedSmallInteger('local_committee_count')->nullable();
            $table->string('catering_provider', 150)->nullable();
            $table->string('lodging_provider', 150)->nullable();
        });

        Schema::table('trainings', function (Blueprint $table) {
            $table->unsignedInteger('registration_quota')->nullable();
            $table->string('participant_list_url', 500)->nullable();
        });

        Schema::create('facilitation_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('execution_id')->constrained('executions')->cascadeOnDelete();
            $table->foreignId('partner_id')->constrained('partners')->restrictOnDelete();
            $table->string('status', 20);
            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('url', 500)->nullable();
            $table->timestamps();
            $table->unique(['execution_id', 'partner_id']);
        });

        Schema::create('execution_committees', function (Blueprint $table) {
            $table->foreignId('execution_id')->constrained('executions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->primary(['execution_id', 'user_id']);
        });

        Schema::create('training_admins', function (Blueprint $table) {
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->primary(['training_id', 'user_id']);
        });

        Schema::create('training_instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('institution', 150)->nullable();
        });

        Schema::create('registration_waves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->date('opens_on');
            $table->date('closes_on');
            $table->string('url', 500)->nullable();
        });

        Schema::create('region_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->string('area', 150);
            $table->unsignedInteger('participants');
        });
    }

    public function down(): void
    {
        foreach (['region_targets', 'registration_waves', 'training_instructors', 'training_admins', 'execution_committees', 'facilitation_letters'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('trainings', fn (Blueprint $table) => $table->dropColumn(['registration_quota', 'participant_list_url']));
        Schema::table('executions', fn (Blueprint $table) => $table->dropColumn([
            'training_venue', 'opening_venue', 'local_committee_count', 'catering_provider', 'lodging_provider',
        ]));
    }
};
