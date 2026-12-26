<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academies', function (Blueprint $table) {
            $table->string('onboarding_criterion', 100)->nullable()->after('name');
        });

        foreach (DB::table('fiscal_years')->pluck('onboarding_threshold', 'id') as $id => $percent) {
            DB::table('academies')->where('fiscal_year_id', $id)->update(['onboarding_criterion' => "Minimal {$percent}% modul"]);
        }

        Schema::table('fiscal_years', function (Blueprint $table) {
            $table->dropColumn('onboarding_threshold');
        });
    }

    /**
     * Kriteria berupa teks bebas tidak dapat dikembalikan menjadi persen, sehingga nilainya menjadi 90 (B6).
     */
    public function down(): void
    {
        Schema::table('fiscal_years', function (Blueprint $table) {
            $table->unsignedTinyInteger('onboarding_threshold')->default(90)->after('year');
        });

        Schema::table('academies', function (Blueprint $table) {
            $table->dropColumn('onboarding_criterion');
        });
    }
};
