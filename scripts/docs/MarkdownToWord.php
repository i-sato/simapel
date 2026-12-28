<?php

declare(strict_types=1);

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\CommonMark\Node\Block\BlockQuote;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\Heading;
use League\CommonMark\Extension\CommonMark\Node\Block\HtmlBlock;
use League\CommonMark\Extension\CommonMark\Node\Block\ListBlock;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use League\CommonMark\Extension\CommonMark\Node\Inline\Emphasis;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Extension\CommonMark\Node\Inline\Link;
use League\CommonMark\Extension\CommonMark\Node\Inline\Strong;
use League\CommonMark\Extension\Table\Table;
use League\CommonMark\Extension\Table\TableCell;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\Extension\Table\TableRow;
use League\CommonMark\Node\Block\Paragraph;
use League\CommonMark\Node\Inline\Newline;
use League\CommonMark\Node\Inline\Text;
use League\CommonMark\Node\Node;
use League\CommonMark\Node\StringContainerHelper;
use League\CommonMark\Parser\MarkdownParser;

/**
 * Menyusun dokumen Word dari berkas Markdown: judul, tabel dan gambar bernomor, serta daftar isi.
 *
 * Judul tabel dan gambar diambil dari komentar "<!-- tabel: … -->" atau "<!-- gambar: … -->"
 * tepat di atasnya, dari baris "**Tabel 1** Judul", atau dari judul bagiannya.
 */
final class MarkdownToWord
{
    private const SMALL_WORDS = ['dan', 'atau', 'di', 'ke', 'dari', 'pada', 'untuk', 'dengan', 'yang', 'sampai', 'lewat', 'oleh', 'dalam', 'terhadap', 'sebagai', 'per'];

    private const ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];

    private readonly WordDocument $word;

    private readonly MarkdownParser $parser;

    private string $title = '';

    private string $front = '';

    /** @var array<int, array{string, string, string}> Entri daftar isi: tingkat, teks, bookmark */
    private array $contents = [];

    /** @var array<string, array<int, array{string, string}>> Entri daftar tabel dan gambar: teks, bookmark */
    private array $captions = ['Tabel' => [], 'Gambar' => []];

    /** @var array<string, int> Nomor bab tiap berkas sumber */
    private array $chapterOf = [];

    /** @var array<string, array<string, int>> Nomor tabel di Markdown => nomor di Word, per berkas */
    private array $renumbered = [];

    /** @var array<string, int> */
    private array $counter = ['Tabel' => 0, 'Gambar' => 0];

    private int $chapter = 0;

    private int $subsection = 0;

    private int $subsubsection = 0;

    /** @var array<string, int> Jumlah diagram yang sudah ditulis per berkas */
    private array $diagrams = [];

    private int $bookmarks = 0;

    private string $source = '';

    private string $lastHeading = '';

    private ?string $caption = null;

    private int $widthPercent;

    /**
     * @param  bool  $formal  Bersampul dan bernomor bab; bila tidak, tata letak dokumen umum
     * @param  bool  $official  Penomoran kedinasan (BAB I, A., 1.) sebagai ganti BAB 1, 1.1, 1.1.1
     */
    public function __construct(private readonly string $docs, private readonly bool $formal, private readonly bool $official = false)
    {
        $this->word = new WordDocument($formal, $official);
        $this->widthPercent = $this->defaultWidth();
        $environment = new Environment;
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new TableExtension);
        $this->parser = new MarkdownParser($environment);
    }

    /** Sampul tanpa nomor halaman. */
    public function cover(string $title, string $subtitle, string $date, string $logo): void
    {
        $this->title = $title;
        $space = static fn (int $before): string => "<w:spacing w:before=\"{$before}\" w:after=\"120\"/>";
        $year = substr($date, -4);
        $this->front = $this->word->paragraph($this->word->run(mb_strtoupper($title)), 'Title', $space(1200))
            .$this->word->paragraph($this->word->run($subtitle), 'Cover')
            .$this->word->paragraph($this->word->image($logo, 'Logo Komdigi', 3_240_000, 96, false), 'Cover', '<w:spacing w:before="2000" w:after="2000"/>')
            .$this->word->paragraph($this->word->run('BLSDM Komdigi Yogyakarta'), 'Cover', $space(1200))
            .$this->word->paragraph($this->word->run('Yogyakarta'), 'Cover')
            .$this->word->paragraph($this->word->run($year), 'Cover')
            .$this->word->paragraph('', 'Normal', $this->word->section(null));
    }

    /** Judul di halaman pertama untuk dokumen umum tanpa sampul. */
    public function title(string $title, string $subtitle): void
    {
        $this->title = $title;
        $this->front = $this->word->paragraph($this->word->run($title), 'Title').$this->word->paragraph($this->word->run($subtitle), 'BodyText');
    }

    /**
     * @param  array<int, array{0: string, 1: string, 2?: string}>  $chapters  Judul bab, berkas sumber, dan isi pengganti bila ada
     */
    public function chapters(array $chapters): void
    {
        foreach ($chapters as $index => [, $file]) {
            $this->chapterOf[$file] = $index + 1;
        }
        foreach ($chapters as [$title, $file]) {
            $this->source = $file;
            $this->heading(1, $title);
            $markdown = $chapters[$this->chapter - 1][2] ?? (string) file_get_contents($this->docs.'/'.$file);
            $this->render($this->resolveNumbers($markdown), 0);
        }
    }

    /** Satu berkas Markdown; judul tingkat dua menjadi judul utama. */
    public function single(string $file): void
    {
        $this->source = $file;
        $this->render((string) file_get_contents($this->docs.'/'.$file), 1);
    }

    public function save(string $path): void
    {
        $this->word->prepend($this->front.$this->contentsPage());
        $this->word->save($path, $this->title);
    }

    private function render(string $markdown, int $promote): void
    {
        foreach ($this->parser->parse($markdown)->children() as $block) {
            $this->block($block, $promote);
        }
    }

    private function block(Node $block, int $promote): void
    {
        match (true) {
            $block instanceof Heading => $block->getLevel() > 1 ? $this->heading($block->getLevel() - $promote, StringContainerHelper::getChildText($block)) : null,
            $block instanceof HtmlBlock => $this->comment($block->getLiteral()),
            $block instanceof Table => $this->table($block),
            $block instanceof ListBlock => $this->list($block, 0, null),
            $block instanceof FencedCode => $block->getInfo() === 'mermaid' ? $this->diagram($block) : $this->code($block->getLiteral()),
            $block instanceof BlockQuote => array_map(fn (Node $child) => $this->block($child, $promote), iterator_to_array($block->children())),
            $block instanceof Paragraph => $this->text($block),
            default => throw new RuntimeException($this->source.': blok belum didukung '.$block::class),
        };
    }

    private function heading(int $level, string $text): void
    {
        $text = (string) preg_replace('/^\d+(\.\d+)*\.?\s+/', '', $text);
        $this->lastHeading = $text;
        $shown = $this->formal ? $this->titleCase($text) : $text;
        $bookmark = $this->bookmarkName();
        $number = '';
        if ($this->formal && $level === 1) {
            $this->chapter++;
            $this->subsection = 0;
            $this->counter = ['Tabel' => 0, 'Gambar' => 0];
        }
        if ($this->formal) {
            $this->subsubsection = $level === 3 ? $this->subsubsection + 1 : 0;
            $this->subsection += $level === 2 ? 1 : 0;
            $number = $this->official
                ? [1 => 'BAB '.self::ROMAN[$this->chapter - 1], 2 => substr('ABCDEFGHIJKLMNOPQRSTUVWXYZ', $this->subsection - 1, 1).'.', 3 => $this->subsubsection.'.'][$level]
                : [1 => "BAB {$this->chapter}", 2 => "{$this->chapter}.{$this->subsection}", 3 => "{$this->chapter}.{$this->subsection}.{$this->subsubsection}"][$level];
        }
        $break = $this->formal && $level === 1 ? '<w:r><w:br/></w:r>' : '';
        $this->contents[] = [(string) $level, trim($number."\t".($level === 1 && $this->formal ? mb_strtoupper($shown) : $shown)), $bookmark];
        $this->word->add($this->word->paragraph($break.$this->bookmark($bookmark, $this->word->run($shown)), 'Heading'.$level));
    }

    private function comment(string $html): void
    {
        if (preg_match('/<!--\s*(?:tabel|gambar):\s*(.+?)(?:\s*\|\s*lebar=(\d+))?\s*-->/s', $html, $match) === 1) {
            $this->caption = $match[1];
            $this->widthPercent = (int) ($match[2] ?? $this->defaultWidth());
        }
    }

    private function text(Paragraph $paragraph): void
    {
        $image = $paragraph->firstChild();
        if ($image instanceof Image && $image->next() === null) {
            $path = dirname($this->docs.'/'.$this->source).'/'.$image->getUrl();
            $this->figure($path, StringContainerHelper::getChildText($image), 96, true);

            return;
        }
        $plain = StringContainerHelper::getChildText($paragraph);
        // Baris "**Tabel 1** Judul" di Markdown menjadi keterangan bernomor otomatis.
        if (preg_match('/^(Tabel|Gambar) [\d.]+ (.+)$/su', $plain, $match) === 1 && $paragraph->firstChild() instanceof Strong) {
            if ($match[1] === 'Tabel') {
                $this->caption = $match[2];
            }

            return;
        }
        $style = $this->formal && $this->subsection === 0 ? 'ChapterText' : 'BodyText';
        $this->word->add($this->word->paragraph($this->inline($paragraph), $style));
    }

    private function list(ListBlock $list, int $depth, ?int $parent): void
    {
        $ordered = $list->getListData()->type === ListBlock::TYPE_ORDERED;
        $number = $ordered ? ($depth > 0 && $parent !== null && $parent >= 10 ? $parent : $this->word->newOrderedList()) : 2;
        foreach ($list->children() as $item) {
            $first = true;
            foreach ($item->children() as $child) {
                if ($child instanceof ListBlock) {
                    $this->list($child, $depth + 1, $number);
                } elseif ($child instanceof Paragraph) {
                    $indent = ($this->formal ? 720 : 0) + 425 * ($depth + 1);
                    $properties = $first ? "<w:numPr><w:ilvl w:val=\"{$depth}\"/><w:numId w:val=\"{$number}\"/></w:numPr>" : "<w:ind w:left=\"{$indent}\"/>";
                    $this->word->add($this->word->paragraph($this->inline($child), 'ListParagraph', $properties));
                    $first = false;
                } else {
                    $this->block($child, 0);
                }
            }
        }
        if ($depth === 0) {
            $this->word->add($this->word->paragraph('', 'Normal'));
        }
    }

    private function code(string $code): void
    {
        $runs = [];
        foreach (explode("\n", rtrim($code)) as $line) {
            $runs[] = $this->word->run($line);
        }
        $this->word->add($this->word->paragraph(implode('<w:r><w:br/></w:r>', $runs), 'Code').$this->word->paragraph('', 'Normal'));
    }

    private function diagram(FencedCode $block): void
    {
        $base = basename($this->source, '.md');
        $order = $this->diagrams[$base] = ($this->diagrams[$base] ?? 0) + 1;
        $hash = substr(sha1(trim($block->getLiteral())), 0, 8);
        $name = sprintf('%s-%d-%s.png', $base, $order, $hash);
        // Dicari menurut isinya, sehingga diagram yang sama di dokumen lain memakai satu gambar.
        $path = (glob($this->docs.'/teknis/gambar/*-'.$hash.'.png') ?: [''])[0];
        if ($path === '') {
            throw new RuntimeException("Diagram {$order} di {$this->source} berubah. Simpan gambarnya (skala 2x) sebagai docs/teknis/gambar/{$name}, lalu hapus gambar lamanya.");
        }
        // Judul diagram boleh ditulis setelahnya, dalam bentuk "**Gambar 1** Judul".
        $next = $block->next();
        if ($next instanceof Paragraph && preg_match('/^Gambar [\d.]+ (.+)$/su', StringContainerHelper::getChildText($next), $match) === 1) {
            $this->caption = $match[1];
        }
        $this->figure($path, $this->caption ?? $this->lastHeading, 230, false);
    }

    private function figure(string $path, string $description, float $pixelsPerInch, bool $screenshot): void
    {
        [$label, $caption] = $this->captionOf('Gambar');
        $this->mention($screenshot ? 'Tampilannya terlihat pada ' : 'Diagramnya terlihat pada ', $label);
        $width = (int) ($this->word->textWidth() * 635 * $this->widthPercent / 100);
        $this->word->add($this->word->paragraph($this->word->image($path, $description, $width, $pixelsPerInch, $screenshot), 'Figure')
            .$this->word->paragraph($caption, 'Caption', '<w:spacing w:before="60" w:after="240"/><w:jc w:val="center"/>'));
        $this->widthPercent = $this->defaultWidth();
    }

    /** Tangkapan layar di panduan dikecilkan agar tetap sehalaman dengan langkahnya. */
    private function defaultWidth(): int
    {
        return $this->formal ? 100 : 76;
    }

    private function table(Table $table): void
    {
        [$label, $caption] = $this->captionOf('Tabel');
        $this->mention('Rinciannya disajikan pada ', $label);

        $rows = [];
        foreach ($table->children() as $section) {
            foreach ($section->children() as $row) {
                $rows[] = array_values(array_filter(iterator_to_array($row instanceof TableRow ? $row->children() : []), static fn (Node $cell): bool => $cell instanceof TableCell));
            }
        }
        $widths = $this->columnWidths($rows);
        $border = static fn (string $side): string => "<w:{$side} w:val=\"single\" w:sz=\"4\" w:space=\"0\" w:color=\"000000\"/>";
        $xml = '<w:tbl><w:tblPr><w:tblW w:w="5000" w:type="pct"/><w:tblBorders>'.implode('', array_map($border, ['top', 'left', 'bottom', 'right', 'insideH', 'insideV'])).'</w:tblBorders><w:tblLayout w:type="fixed"/></w:tblPr><w:tblGrid>'
            .implode('', array_map(static fn (int $width): string => "<w:gridCol w:w=\"{$width}\"/>", $widths)).'</w:tblGrid>';
        foreach ($rows as $index => $cells) {
            $xml .= '<w:tr><w:trPr><w:cantSplit/>'.($index === 0 ? '<w:tblHeader/>' : '').'</w:trPr>';
            foreach ($cells as $column => $cell) {
                $shade = $index === 0 ? '<w:shd w:val="clear" w:color="auto" w:fill="E7E6E6"/><w:vAlign w:val="center"/>' : '';
                $xml .= "<w:tc><w:tcPr><w:tcW w:w=\"{$widths[$column]}\" w:type=\"dxa\"/>{$shade}</w:tcPr>"
                    .$this->word->paragraph($this->inline($cell, $index === 0 ? '<w:b/>' : '', true), 'TableText', $index === 0 ? '<w:jc w:val="center"/>' : '').'</w:tc>';
            }
            $xml .= '</w:tr>';
        }
        $this->word->add($this->word->paragraph($caption, 'Caption', '<w:keepNext/>').$xml.'</w:tbl>'.$this->word->paragraph('', 'Normal', '<w:spacing w:after="240" w:line="20" w:lineRule="exact"/>'));
    }

    /**
     * Kolom sempit cukup untuk kata terpanjangnya, sisanya dibagi menurut panjang isi.
     *
     * @param  array<int, array<int, Node>>  $rows
     * @return array<int, int>
     */
    private function columnWidths(array $rows): array
    {
        $total = $this->word->textWidth();
        $minimum = $weight = [];
        foreach ($rows[0] as $column => $_) {
            $longest = $length = 0;
            foreach ($rows as $index => $cells) {
                $text = StringContainerHelper::getChildText($cells[$column] ?? $rows[0][$column]);
                foreach (preg_split('/[\s\/_.,]+/u', $text) ?: [] as $word) {
                    $longest = max($longest, (mb_strlen($word) + 0.4 * preg_match_all('/[\p{Lu}\d]/u', $word)) * ($index === 0 ? 1.12 : 1));
                }
                $length = max($length, min(mb_strlen($text), 500));
            }
            $minimum[$column] = (int) min($longest * 116 + 216, $total * 0.3);
            $weight[$column] = $length ** 0.75;
        }
        $spare = max(0, $total - array_sum($minimum));
        $scale = min(1, $total / array_sum($minimum));
        $widths = array_map(static fn (int $least, float $share): int => (int) ($least * $scale + $spare * $share / array_sum($weight)), $minimum, $weight);
        $widths[count($widths) - 1] += $total - array_sum($widths);

        return $widths;
    }

    private function inline(Node $parent, string $format = '', bool $inTable = false): string
    {
        $runs = '';
        foreach ($parent->children() as $node) {
            $runs .= match (true) {
                $node instanceof Text => $this->word->run($this->reference($node), $format),
                $node instanceof Newline => $this->word->run(' ', $format),
                // Titik putus tak terlihat agar nama berkas dan rute yang panjang dapat turun baris; perintah dibiarkan supaya aman disalin.
                $node instanceof Code => $this->word->run(mb_strlen($node->getLiteral()) > ($inTable ? 14 : 24) && ! str_contains($node->getLiteral(), ' ') ? (string) preg_replace('/([\/_.,:]|(?<=[a-z])(?=[A-Z]))/', "$1\u{200B}", $node->getLiteral()) : $node->getLiteral(), $format),
                $node instanceof Strong => $this->inline($node, '<w:b/>'.$format, $inTable),
                $node instanceof Emphasis => $this->inline($node, $format.'<w:i/>', $inTable),
                $node instanceof Link => $this->link($node, $format, $inTable),
                default => $this->word->run(StringContainerHelper::getChildText($node), $format),
            };
        }

        return $runs;
    }

    private function link(Link $link, string $format, bool $inTable): string
    {
        $url = $link->getUrl();
        if (str_starts_with($url, 'http')) {
            return $this->word->hyperlink($url, $this->inline($link, $format, $inTable));
        }
        $chapter = $this->chapterOf($url);
        $text = StringContainerHelper::getChildText($link);
        if ($chapter === null || preg_match('/\.md$|\/$/', $text) !== 1) {
            return $this->inline($link, $format, $inTable);
        }
        $section = preg_match('/#(\d+)-/', $url, $match) === 1 ? "subbab {$chapter}.{$match[1]}" : "Bab {$chapter}";

        return $this->word->run($section, $format);
    }

    /** Rujukan "bagian 5" menjadi nomor subbab, dan kotak centang Markdown dihapus karena butirnya sudah bertanda. */
    private function reference(Text $node): string
    {
        $text = (string) preg_replace('/^\[ \] /', '', $node->getLiteral());
        if (! $this->formal) {
            return $text;
        }
        $link = $node->parent() instanceof Link ? $node->parent() : $node->previous();
        $linked = $link instanceof Link ? $this->chapterOf($link->getUrl()) : $this->chapter;
        if ($linked === null) {
            return $text;
        }

        return (string) preg_replace_callback('/\bbagian (\d+(?:\.\d+)?)/', fn (array $match): string => 'subbab '.$linked.'.'.$match[1], $text);
    }

    private function chapterOf(string $url): ?int
    {
        $path = strtok($url, '#');
        if ($path === false || str_starts_with($url, '#')) {
            return $this->chapter ?: null;
        }
        $parts = [];
        foreach (explode('/', dirname($this->source).'/'.$path) as $part) {
            if ($part === '..') {
                array_pop($parts);
            } elseif ($part !== '.') {
                $parts[] = $part;
            }
        }

        return $this->chapterOf[implode('/', $parts)] ?? null;
    }

    /** Nomor tabel dan gambar yang ditulis manual disesuaikan dengan urutan dan bab di Word. */
    private function resolveNumbers(string $markdown): string
    {
        $map = [];
        $counter = ['Tabel' => 0, 'Gambar' => 0];
        preg_match_all('/^\*\*(Tabel|Gambar) (\d+)\*\*/m', $markdown, $matches, PREG_SET_ORDER);
        foreach ($matches as [, $kind, $number]) {
            $map["{$kind} {$number}"] = ++$counter[$kind];
        }
        $this->renumbered[$this->source] = $map;
        $business = 'proses-bisnis/alur-bisnis-baru.md';
        $markdown = (string) preg_replace_callback('/(Tabel|Gambar) (\d+)(?= \[alur bisnis)/', fn (array $match): string => $match[1].' '.$this->chapterOf[$business].'.'.$this->renumbered[$business][$match[0]], $markdown);

        return $map === [] ? $markdown : (string) preg_replace_callback('/(?<!\*)(Tabel|Gambar) (\d+)\b(?!\.\d)/', fn (array $match): string => isset($map[$match[0]]) ? "{$match[1]} {$this->chapter}.{$map[$match[0]]}" : $match[0], $markdown);
    }

    /**
     * @return array{array{string, string}, string} Label beserta bookmark-nya, dan isi paragraf keterangan
     */
    private function captionOf(string $kind): array
    {
        $caption = $this->caption ?? $this->titleCase((string) preg_replace('/^[a-z_]+: /', '', $this->lastHeading));
        $this->caption = null;
        $number = (string) ++$this->counter[$kind];
        $label = $kind.' '.($this->formal ? $this->chapter.'.' : '').$number;
        $bookmark = $this->bookmarkName();
        $this->captions[$kind][] = [$label."\t".strip_tags($caption), $bookmark];
        $bold = '<w:b/>';
        $field = $this->formal
            ? $this->word->run($this->chapter.'.', $bold).$this->word->field("SEQ {$kind} \\* ARABIC".($number === '1' ? ' \\r 1' : ''), $number, $bold)
            : $this->word->field("SEQ {$kind} \\* ARABIC", $number, $bold);

        return [[$label, $bookmark], $this->bookmark($bookmark, $this->word->run($kind.' ', $bold).$field).$this->word->run(' '.str_replace(['*', '`'], '', $caption))];
    }

    /**
     * Setiap tabel dan gambar disebut dalam teks sebelum muncul.
     *
     * @param  array{string, string}  $label
     */
    private function mention(string $lead, array $label): void
    {
        $style = $this->formal && $this->subsection === 0 ? 'ChapterText' : 'BodyText';
        $this->word->add($this->word->paragraph($this->word->run($lead).$this->word->field("REF {$label[1]} \\h", $label[0]).$this->word->run('.'), $style, '<w:keepNext/>'));
    }

    private function contentsPage(): string
    {
        $entry = fn (string $style, string $text, string $bookmark, string $before = '', string $after = ''): string => $this->word->paragraph(
            $before.implode('<w:r><w:tab/></w:r>', array_map(fn (string $part): string => $this->word->run($part), explode("\t", $text))).'<w:r><w:tab/></w:r>'.$this->word->field("PAGEREF {$bookmark} \\h", '').$after,
            $style,
            str_contains($text, "\t") ? '<w:tabs><w:tab w:val="left" w:pos="'.['TOC1' => 992, 'TOC2' => 851, 'TOC3' => 1702, 'TableofFigures' => 1418][$style].'"/></w:tabs>' : '',
        );
        $begin = static fn (string $instruction): string => '<w:r><w:fldChar w:fldCharType="begin"/></w:r><w:r><w:instrText xml:space="preserve"> '.WordDocument::escape($instruction).' </w:instrText></w:r><w:r><w:fldChar w:fldCharType="separate"/></w:r>';
        $end = '<w:r><w:fldChar w:fldCharType="end"/></w:r>';
        $page = function (string $title, string $instruction, array $entries, string $label) use ($entry, $begin, $end): string {
            $heading = $this->formal ? $this->word->paragraph($this->word->run($title), 'Heading1', '<w:numPr><w:ilvl w:val="0"/><w:numId w:val="0"/></w:numPr><w:ind w:left="0" w:firstLine="0"/>') : $this->word->paragraph($this->word->run($title, '<w:b/><w:sz w:val="28"/>'), 'Normal', '<w:keepNext/><w:spacing w:before="240" w:after="120"/>');
            $xml = $heading.$this->word->paragraph(($label === '' ? '' : $this->word->run($label)).'<w:r><w:tab/></w:r>'.$this->word->run('Halaman'), 'Normal', '<w:keepNext/><w:tabs><w:tab w:val="right" w:pos="'.$this->word->textWidth().'"/></w:tabs><w:spacing w:after="60"/>');
            $last = count($entries) - 1;
            foreach ($entries as $index => [$style, $text, $bookmark]) {
                $xml .= $entry($style, $text, $bookmark, $index === 0 ? $begin($instruction) : '', $index === $last ? $end : '');
            }

            return $xml;
        };
        $levels = $this->formal ? '1-3' : '1-2';
        $xml = $page('Daftar Isi', "TOC \\o \"{$levels}\" \\h \\z \\u", array_map(static fn (array $item): array => ['TOC'.$item[0], $item[1], $item[2]], $this->contents), '');
        if ($this->formal) {
            foreach ($this->captions as $kind => $items) {
                $xml .= $page("Daftar {$kind}", "TOC \\h \\z \\c \"{$kind}\"", array_map(static fn (array $item): array => ['TableofFigures', $item[0], $item[1]], $items), $kind);
            }

            return $xml.$this->word->paragraph('', 'Normal', $this->word->section('lowerRoman'));
        }

        return $xml.$this->word->paragraph('<w:r><w:br w:type="page"/></w:r>');
    }

    private function titleCase(string $text): string
    {
        $words = explode(' ', $text);
        foreach ($words as $index => $word) {
            if ($index === 0 || ! in_array($word, self::SMALL_WORDS, true)) {
                // Nama tabel dan berkas dibiarkan apa adanya.
                $words[$index] = preg_match('/[_.]|^[a-z]+:$/', $word) === 1 ? $word : (string) preg_replace_callback('/^\(?\p{Ll}/u', static fn (array $match): string => mb_strtoupper($match[0]), $word);
            }
        }

        return implode(' ', $words);
    }

    private function bookmarkName(): string
    {
        return '_Ref'.str_pad((string) ++$this->bookmarks, 6, '0', STR_PAD_LEFT);
    }

    private function bookmark(string $name, string $runs): string
    {
        $id = (int) substr($name, 4);

        return "<w:bookmarkStart w:id=\"{$id}\" w:name=\"{$name}\"/>{$runs}<w:bookmarkEnd w:id=\"{$id}\"/>";
    }
}
