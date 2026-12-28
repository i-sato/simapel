<?php

// Membuat docs/word/*.docx dari dokumentasi Markdown. Dijalankan lewat `make docs`.

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/docs/WordDocument.php';
require __DIR__.'/docs/MarkdownToWord.php';

$docs = dirname(__DIR__).'/docs';
$today = getenv('DOCS_DATE') ?: date('Y-m-d');
$months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
[$year, $month, $day] = array_map(intval(...), explode('-', $today));
$date = $day.' '.$months[$month - 1].' '.$year;

/** Daftar ADR sebagai tabel; isi lengkapnya tetap di Markdown. */
$decisions = "Isi lengkap setiap keputusan ada di `docs/adr/` pada repositori.\n\n<!-- tabel: Daftar Keputusan Arsitektur -->\n\n| Nomor | Keputusan | Status |\n|---|---|---|\n";
foreach (glob($docs.'/adr/*.md') ?: [] as $file) {
    $text = (string) file_get_contents($file);
    if (preg_match('/^# ADR (\d+)\s*(?:—|:)\s*(.+)$/mu', $text, $title) !== 1 || preg_match('/^- Status: (.+)$/m', $text, $status) !== 1) {
        throw new RuntimeException("Judul atau status tidak ditemukan di {$file}.");
    }
    $decisions .= sprintf("| %s | %s | %s |\n", $title[1], $title[2], $status[1]);
}

$technical = [
    ['Spesifikasi Teknis', 'teknis/spesifikasi-teknis.md'],
    ['Alur Bisnis', 'proses-bisnis/alur-bisnis-baru.md'],
    ['Use Case', 'teknis/use-case.md'],
    ['Hak Akses', 'teknis/hak-akses.md'],
    ['Alur Proses dan Status', 'teknis/alur-dan-status.md'],
    ['Arsitektur', 'arsitektur.md'],
    ['Model Data', 'teknis/model-data.md'],
    ['Keamanan', 'keamanan.md'],
    ['Pelindungan Data Pribadi', 'kepatuhan-pdp.md'],
    ['Pengujian', 'pengujian.md'],
    ['Instalasi dan Pengembangan', 'pengembangan.md'],
    ['Operasional', 'teknis/operasional.md'],
    ['CI/CD', 'ci-cd.md'],
    ['Keputusan Arsitektur', 'adr/', $decisions],
    ['Rencana Pengembangan', 'rencana-pengembangan.md'],
    ['Glosarium', 'glosarium.md'],
];

$manual = new MarkdownToWord($docs, formal: true);
$manual->cover('Dokumentasi Teknis SIMAPEL', 'Sistem Informasi Pengelolaan Pelatihan', $date, __DIR__.'/docs/logo-komdigi.png');
$manual->chapters($technical);
$manual->save($docs.'/word/dokumentasi-teknis-simapel.docx');

$report = new MarkdownToWord($docs, formal: true, official: true);
$report->cover('Laporan Pengembangan SIMAPEL', 'Sistem Informasi Pengelolaan Pelatihan', $date, __DIR__.'/docs/logo-komdigi.png');
$report->single('laporan/laporan-simapel.md');
$report->save($docs.'/word/laporan-simapel.docx');

$guide = new MarkdownToWord($docs, formal: false);
$guide->title('Panduan Pengguna SIMAPEL', 'BLSDM Komdigi Yogyakarta, '.$date);
$guide->single('panduan/panduan-pengguna.md');
$guide->save($docs.'/word/panduan-pengguna-simapel.docx');

echo "docs/word/dokumentasi-teknis-simapel.docx\ndocs/word/laporan-simapel.docx\ndocs/word/panduan-pengguna-simapel.docx\n";
