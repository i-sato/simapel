<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tema menjadi daftar acuan. Tema pelatihan lama yang ejaannya setara digabung menjadi satu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('normalized_name', 200)->unique();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('trainings', function (Blueprint $table) {
            $table->foreignId('theme_id')->nullable()->after('academy_id')->constrained('themes')->restrictOnDelete();
        });

        foreach (DB::table('trainings')->orderBy('id')->get(['id', 'theme']) as $training) {
            $key = trim((string) preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($training->theme)));
            $key = $key === '' ? $training->theme : $key;
            DB::table('themes')->insertOrIgnore(['name' => $training->theme, 'normalized_name' => $key, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('trainings')->where('id', $training->id)->update(['theme_id' => DB::table('themes')->where('normalized_name', $key)->value('id')]);
        }

        Schema::table('trainings', function (Blueprint $table) {
            $table->unsignedBigInteger('theme_id')->nullable(false)->change();
            $table->dropColumn('theme');
        });
    }

    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('theme', 200)->default('')->after('academy_id');
        });

        DB::table('trainings')->update(['theme' => DB::raw('(select name from themes where themes.id = trainings.theme_id)')]);

        Schema::table('trainings', function (Blueprint $table) {
            $table->string('theme', 200)->default(null)->change();
            $table->dropConstrainedForeignId('theme_id');
        });

        Schema::dropIfExists('themes');
    }
};
