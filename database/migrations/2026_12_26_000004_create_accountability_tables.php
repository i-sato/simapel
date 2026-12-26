<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Isi awal daftar bukti standar mengikuti Tabel 7 di docs/proses-bisnis/alur-bisnis-baru.md.
     */
    private const STANDARDS = [
        ['ST Panitia', 'st', 'pelaksanaan', 'wajib', 'wajib'],
        ['Bukti katering', 'katering', 'pelaksanaan', 'wajib', null],
        ['Bukti penginapan', 'penginapan', 'pelaksanaan', 'wajib', null],
        ['BA Peserta', 'ba', 'pelatihan', 'wajib', 'wajib'],
        ['SK Peserta', 'sk', 'pelatihan', 'wajib', 'wajib'],
        ['ST Peserta', 'st', 'pelatihan', 'wajib', 'wajib'],
        ['Laporan', 'laporan', 'pelatihan', 'wajib_setelah_selesai', 'wajib_setelah_selesai'],
    ];

    public function up(): void
    {
        Schema::create('accountability_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('kind', 20);
            $table->string('scope', 20);
            $table->string('onsite_requirement', 30)->nullable();
            $table->string('remote_requirement', 30)->nullable();
            $table->unsignedSmallInteger('position');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('accountability_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('execution_id')->constrained('executions')->cascadeOnDelete();
            $table->foreignId('training_id')->nullable()->constrained('trainings')->cascadeOnDelete();
            $table->foreignId('standard_evidence_id')->nullable()->constrained('accountability_templates')->restrictOnDelete();
            $table->string('kind', 20)->index();
            $table->string('name', 150);
            $table->string('requirement', 30);
            $table->unsignedSmallInteger('position');
            $table->string('url', 500)->nullable();
            $table->date('document_date')->nullable();
            $table->string('waiver_reason', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        foreach (self::STANDARDS as $index => [$name, $kind, $scope, $onsite, $remote]) {
            DB::table('accountability_templates')->insert([
                'name' => $name, 'kind' => $kind, 'scope' => $scope, 'onsite_requirement' => $onsite, 'remote_requirement' => $remote,
                'position' => $index + 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('accountability_items');
        Schema::dropIfExists('accountability_templates');
    }
};
