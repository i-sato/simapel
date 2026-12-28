<?php

declare(strict_types=1);

namespace Tests\Unit\Docs;

use MarkdownToWord;
use PHPUnit\Framework\TestCase;
use ZipArchive;

require_once __DIR__.'/../../../scripts/docs/WordDocument.php';
require_once __DIR__.'/../../../scripts/docs/MarkdownToWord.php';

final class MarkdownToWordTest extends TestCase
{
    private string $folder;

    protected function setUp(): void
    {
        $this->folder = sys_get_temp_dir().'/simapel-docs-'.bin2hex(random_bytes(4));
        mkdir($this->folder);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->folder.'/*') ?: []);
        rmdir($this->folder);
    }

    public function test_tables_are_numbered_per_chapter_and_links_point_to_chapters(): void
    {
        file_put_contents($this->folder.'/satu.md', "# Satu\n\n## 1. Isi\n\n<!-- tabel: Daftar Peran -->\n\n| Peran | Tugas |\n|---|---|\n| Pegawai | Melihat |\n\nLihat [dua.md](dua.md).\n");
        file_put_contents($this->folder.'/dua.md', "# Dua\n\n## Isi\n\n| A | B |\n|---|---|\n| 1 | 2 |\n");

        $text = $this->build([['Bab satu', 'satu.md'], ['Bab dua', 'dua.md']]);

        self::assertStringContainsString('Tabel 1.1 Daftar Peran', $text);
        self::assertStringContainsString('Tabel 2.1 Isi', $text);
        self::assertStringContainsString('Lihat Bab 2.', $text);
    }

    public function test_changed_diagram_without_picture_stops_the_build(): void
    {
        file_put_contents($this->folder.'/satu.md', "# Satu\n\n## Alur\n\n```mermaid\nflowchart LR\n  A --> B\n```\n");

        $this->expectExceptionMessage('Diagram 1 di satu.md berubah');

        $this->build([['Bab satu', 'satu.md']]);
    }

    public function test_official_report_uses_roman_chapters_and_lettered_sections(): void
    {
        file_put_contents($this->folder.'/laporan.md', "# Laporan\n\n## Pendahuluan\n\n### Tujuan\n\nIsi.\n\n## Penutup\n\n### Kesimpulan\n\n| A | B |\n|---|---|\n| 1 | 2 |\n");
        $document = new MarkdownToWord($this->folder, true, true);
        $document->single('laporan.md');

        $text = $this->textOf($document);

        self::assertStringContainsString('BAB IPENDAHULUAN', $text);
        self::assertStringContainsString('BAB IIPENUTUP', $text);
        self::assertStringContainsString('A.Kesimpulan', $text);
        self::assertStringContainsString('Tabel 2.1 Kesimpulan', $text);
    }

    /** @param array<int, array{string, string}> $chapters */
    private function build(array $chapters): string
    {
        $document = new MarkdownToWord($this->folder, true);
        $document->cover('Judul', 'Subjudul', '27 Desember 2026', __DIR__.'/../../../scripts/docs/logo-komdigi.png');
        $document->chapters($chapters);

        return $this->textOf($document);
    }

    private function textOf(MarkdownToWord $document): string
    {
        $document->save($this->folder.'/hasil.docx');

        $zip = new ZipArchive;
        self::assertTrue($zip->open($this->folder.'/hasil.docx'));
        $xml = (string) $zip->getFromName('word/document.xml');
        $zip->close();
        self::assertNotFalse(simplexml_load_string($xml));

        return strip_tags((string) preg_replace('/<w:instrText.*?<\/w:instrText>/s', '', $xml));
    }
}
