<?php

declare(strict_types=1);

/**
 * Paket .docx minimal: gaya, penomoran, gambar, dan bagian halaman sesuai format dokumen instansi.
 * Isi halaman ditambahkan sebagai WordprocessingML lewat add().
 */
final class WordDocument
{
    private string $body = '';

    /** @var array<string, string> Berkas media: nama => lokasi asli */
    private array $media = [];

    /** @var array<int, array{string, string, bool}> Relasi: tipe, tujuan, eksternal */
    private array $relations = [];

    private int $orderedLists = 0;

    /**
     * @param  bool  $formal  Tata letak kedinasan/ilmiah (bab bernomor, spasi 1,5) atau dokumen umum
     */
    public function __construct(private readonly bool $formal, private readonly bool $official = false) {}

    /** Lebar area teks dalam twip. */
    public function textWidth(): int
    {
        return $this->formal ? 11906 - 1701 - 1418 : 11906 - 2 * 1440;
    }

    public function add(string $xml): void
    {
        $this->body .= $xml;
    }

    /** Menyisipkan bagian depan yang baru dapat disusun setelah isinya lengkap. */
    public function prepend(string $xml): void
    {
        $this->body = $xml.$this->body;
    }

    /**
     * @param  string  $runs  Isi paragraf berupa w:r
     * @param  string  $properties  Isi tambahan w:pPr setelah gaya
     */
    public function paragraph(string $runs, string $style = 'Normal', string $properties = ''): string
    {
        return "<w:p><w:pPr><w:pStyle w:val=\"{$style}\"/>{$properties}</w:pPr>{$runs}</w:p>";
    }

    /**
     * @param  string  $format  Isi w:rPr, mis. "<w:b/>"
     */
    public function run(string $text, string $format = ''): string
    {
        $properties = $format === '' ? '' : "<w:rPr>{$format}</w:rPr>";

        return "<w:r>{$properties}<w:t xml:space=\"preserve\">".self::escape($text).'</w:t></w:r>';
    }

    /** Field Word dengan hasil sementara, yang dihitung ulang saat dokumen dibuka. */
    public function field(string $instruction, string $cached, string $format = ''): string
    {
        $properties = $format === '' ? '' : "<w:rPr>{$format}</w:rPr>";

        return "<w:r>{$properties}<w:fldChar w:fldCharType=\"begin\"/></w:r><w:r>{$properties}<w:instrText xml:space=\"preserve\"> "
            .self::escape($instruction)." </w:instrText></w:r><w:r>{$properties}<w:fldChar w:fldCharType=\"separate\"/></w:r>"
            .$this->run($cached, $format)."<w:r>{$properties}<w:fldChar w:fldCharType=\"end\"/></w:r>";
    }

    public function hyperlink(string $url, string $runs): string
    {
        return '<w:hyperlink r:id="'.$this->relate('hyperlink', $url, true).'">'.$runs.'</w:hyperlink>';
    }

    /** Daftar bernomor baru yang dimulai dari 1. Nilainya dipakai sebagai w:numId. */
    public function newOrderedList(): int
    {
        return 10 + $this->orderedLists++;
    }

    /**
     * @param  int  $maxWidth  Lebar maksimal dalam EMU
     */
    public function image(string $path, string $description, int $maxWidth, float $pixelsPerInch, bool $border): string
    {
        [$width, $height] = getimagesize($path) ?: throw new RuntimeException("Gambar tidak terbaca: {$path}");
        $name = basename($path);
        $this->media[$name] = $path;
        $id = $this->relate('image', 'media/'.$name);
        $maxHeight = 7_200_000;
        $scale = min(914400 / $pixelsPerInch, $maxWidth / $width, $maxHeight / $height);
        [$cx, $cy] = [(int) ($width * $scale), (int) ($height * $scale)];
        $number = count($this->relations);
        $line = $border ? '<a:ln w="9525"><a:solidFill><a:srgbClr val="808080"/></a:solidFill></a:ln>' : '';
        $description = self::escape($description);

        return "<w:r><w:drawing><wp:inline distT=\"0\" distB=\"0\" distL=\"0\" distR=\"0\"><wp:extent cx=\"{$cx}\" cy=\"{$cy}\"/>"
            ."<wp:docPr id=\"{$number}\" name=\"Gambar {$number}\" descr=\"{$description}\"/><a:graphic><a:graphicData uri=\"http://schemas.openxmlformats.org/drawingml/2006/picture\">"
            ."<pic:pic><pic:nvPicPr><pic:cNvPr id=\"{$number}\" name=\"{$name}\"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed=\"{$id}\"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>"
            ."<pic:spPr><a:xfrm><a:off x=\"0\" y=\"0\"/><a:ext cx=\"{$cx}\" cy=\"{$cy}\"/></a:xfrm><a:prstGeom prst=\"rect\"><a:avLst/></a:prstGeom>{$line}</pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r>";
    }

    /**
     * Pengaturan halaman. Bagian selain yang terakhir ditutup dengan paragraf kosong berisi hasil ini.
     *
     * @param  string|null  $numbering  "lowerRoman", "decimal", atau null bila tanpa nomor halaman
     */
    public function section(?string $numbering): string
    {
        $margins = $this->formal ? 'w:top="1701" w:bottom="1418" w:left="1701" w:right="1418"' : 'w:top="1440" w:bottom="1440" w:left="1440" w:right="1440"';
        $footer = $numbering === null ? 'footer2.xml' : 'footer1.xml';
        $format = $numbering === null ? '' : "<w:pgNumType w:fmt=\"{$numbering}\" w:start=\"1\"/>";

        return '<w:sectPr><w:footerReference w:type="default" r:id="'.$this->relate('footer', $footer)."\"/><w:type w:val=\"nextPage\"/><w:pgSz w:w=\"11906\" w:h=\"16838\"/><w:pgMar {$margins} w:header=\"708\" w:footer=\"708\" w:gutter=\"0\"/>{$format}</w:sectPr>";
    }

    public function save(string $path, string $title): void
    {
        $namespaces = 'xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"';
        $header = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'."\n";
        $office = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/';
        $main = 'application/vnd.openxmlformats-officedocument.wordprocessingml.';

        $document = $header."<w:document {$namespaces}><w:body>{$this->body}".$this->section('decimal').'</w:body></w:document>';
        foreach (['styles', 'numbering', 'settings'] as $part) {
            $this->relate($part, $part.'.xml');
        }
        $relations = '';
        foreach ($this->relations as $index => [$type, $target, $external]) {
            $relations .= '<Relationship Id="rId'.($index + 1)."\" Type=\"{$office}{$type}\" Target=\"".self::escape($target).'"'.($external ? ' TargetMode="External"' : '').'/>';
        }

        $files = [
            '[Content_Types].xml' => '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Default Extension="png" ContentType="image/png"/>'
                ."<Override PartName=\"/word/document.xml\" ContentType=\"{$main}document.main+xml\"/><Override PartName=\"/word/styles.xml\" ContentType=\"{$main}styles+xml\"/><Override PartName=\"/word/numbering.xml\" ContentType=\"{$main}numbering+xml\"/><Override PartName=\"/word/settings.xml\" ContentType=\"{$main}settings+xml\"/>"
                ."<Override PartName=\"/word/footer1.xml\" ContentType=\"{$main}footer+xml\"/><Override PartName=\"/word/footer2.xml\" ContentType=\"{$main}footer+xml\"/><Override PartName=\"/docProps/core.xml\" ContentType=\"application/vnd.openxmlformats-package.core-properties+xml\"/></Types>",
            '_rels/.rels' => "<Relationships xmlns=\"http://schemas.openxmlformats.org/package/2006/relationships\"><Relationship Id=\"rId1\" Type=\"{$office}officeDocument\" Target=\"word/document.xml\"/><Relationship Id=\"rId2\" Type=\"http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties\" Target=\"docProps/core.xml\"/></Relationships>",
            'docProps/core.xml' => '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/"><dc:title>'.self::escape($title).'</dc:title><dc:creator>BLSDM Komdigi Yogyakarta</dc:creator><dc:language>id-ID</dc:language></cp:coreProperties>',
            'word/_rels/document.xml.rels' => "<Relationships xmlns=\"http://schemas.openxmlformats.org/package/2006/relationships\">{$relations}</Relationships>",
            'word/styles.xml' => "<w:styles {$namespaces}>".$this->styles().'</w:styles>',
            'word/numbering.xml' => "<w:numbering {$namespaces}>".$this->numbering().'</w:numbering>',
            // Daftar isi dan nomor halaman dihitung Word saat dokumen dibuka.
            'word/settings.xml' => "<w:settings {$namespaces}><w:updateFields w:val=\"true\"/><w:compat><w:compatSetting w:name=\"compatibilityMode\" w:uri=\"http://schemas.microsoft.com/office/word\" w:val=\"15\"/></w:compat></w:settings>",
            'word/footer1.xml' => "<w:ftr {$namespaces}>".$this->paragraph($this->field('PAGE', '1'), 'Footer').'</w:ftr>',
            'word/footer2.xml' => "<w:ftr {$namespaces}>".$this->paragraph('', 'Footer').'</w:ftr>',
        ];

        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Tidak dapat menulis {$path}");
        }
        foreach ($files as $name => $content) {
            $zip->addFromString($name, $header.$content);
        }
        $zip->addFromString('word/document.xml', $document);
        foreach ($this->media as $name => $source) {
            $zip->addFile($source, 'word/media/'.$name);
        }
        $zip->close();
    }

    public static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function relate(string $type, string $target, bool $external = false): string
    {
        $index = array_search([$type, $target, $external], $this->relations, true);
        if ($index === false) {
            $index = count($this->relations);
            $this->relations[] = [$type, $target, $external];
        }

        return 'rId'.($index + 1);
    }

    private function styles(): string
    {
        $style = static fn (string $id, string $name, string $paragraph, string $run = '', string $basedOn = 'Normal'): string => "<w:style w:type=\"paragraph\" w:styleId=\"{$id}\"><w:name w:val=\"{$name}\"/>"
            .($id === 'Normal' ? '' : "<w:basedOn w:val=\"{$basedOn}\"/>")."<w:qFormat/><w:pPr>{$paragraph}</w:pPr><w:rPr>{$run}</w:rPr></w:style>";
        $plain = '<w:spacing w:before="0" w:after="0" w:line="240" w:lineRule="auto"/>';
        $width = $this->textWidth();
        $size = static fn (int $points): string => '<w:sz w:val="'.($points * 2).'"/><w:szCs w:val="'.($points * 2).'"/>';
        $toc = static fn (int $indent, int $hanging): string => "<w:tabs><w:tab w:val=\"right\" w:leader=\"dot\" w:pos=\"{$width}\"/></w:tabs><w:spacing w:before=\"0\" w:after=\"60\" w:line=\"240\" w:lineRule=\"auto\"/><w:ind w:left=\"".($indent + $hanging)."\" w:right=\"567\" w:hanging=\"{$hanging}\"/>";

        $body = $this->formal
            ? '<w:spacing w:after="360" w:line="360" w:lineRule="auto"/><w:ind w:left="720" w:firstLine="720"/><w:jc w:val="both"/>'
            : '<w:spacing w:after="120" w:line="276" w:lineRule="auto"/><w:jc w:val="both"/>';
        $list = $this->formal ? '<w:spacing w:after="60" w:line="360" w:lineRule="auto"/><w:jc w:val="both"/>' : '<w:spacing w:after="60" w:line="276" w:lineRule="auto"/><w:jc w:val="both"/>';
        $headings = $this->formal
            ? $style('Heading1', 'heading 1', '<w:keepNext/><w:pageBreakBefore/><w:numPr><w:ilvl w:val="0"/><w:numId w:val="1"/></w:numPr><w:spacing w:after="480" w:line="360" w:lineRule="auto"/><w:jc w:val="center"/><w:outlineLvl w:val="0"/>', '<w:b/><w:caps/>'.$size(14))
                .$style('Heading2', 'heading 2', '<w:keepNext/><w:numPr><w:ilvl w:val="1"/><w:numId w:val="1"/></w:numPr><w:spacing w:before="240" w:after="180" w:line="360" w:lineRule="auto"/><w:outlineLvl w:val="1"/>', '<w:b/>'.$size(12))
                .$style('Heading3', 'heading 3', '<w:keepNext/><w:numPr><w:ilvl w:val="2"/><w:numId w:val="1"/></w:numPr><w:spacing w:before="240" w:after="180" w:line="360" w:lineRule="auto"/><w:outlineLvl w:val="2"/>', '<w:b/>'.$size(12))
            : $style('Heading1', 'heading 1', '<w:keepNext/><w:spacing w:before="360" w:after="120"/><w:outlineLvl w:val="0"/>', '<w:b/>'.$size(14))
                .$style('Heading2', 'heading 2', '<w:keepNext/><w:spacing w:before="240" w:after="80"/><w:outlineLvl w:val="1"/>', '<w:b/>'.$size(12));

        return '<w:docDefaults><w:rPrDefault><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial" w:cs="Arial" w:eastAsia="Arial"/><w:color w:val="000000"/>'.$size(12).'<w:lang w:val="id-ID"/></w:rPr></w:rPrDefault></w:docDefaults>'
            .str_replace('w:styleId="Normal"', 'w:default="1" w:styleId="Normal"', $style('Normal', 'Normal', $plain))
            .$style('BodyText', 'Body Text', $body)
            // Langsung di bawah judul bab, sebelum subbab pertama: rata margin.
            .$style('ChapterText', 'Chapter Text', $this->formal ? '<w:ind w:left="0" w:firstLine="720"/>' : '', '', 'BodyText')
            .$style('ListParagraph', 'List Paragraph', $list)
            .$headings
            .$style('Title', 'Title', '<w:spacing w:after="120"/>'.($this->formal ? '<w:jc w:val="center"/>' : ''), '<w:b/>'.$size(16))
            .$style('Cover', 'Cover', '<w:spacing w:after="120"/><w:jc w:val="center"/>', $size(14))
            .$style('Caption', 'caption', '<w:spacing w:before="120" w:after="120"/>', $size(11))
            .$style('Figure', 'Figure', '<w:keepNext/><w:spacing w:before="120" w:after="60"/><w:jc w:val="center"/>')
            .$style('TableText', 'Table Text', '<w:spacing w:before="40" w:after="40"/>', $size(11))
            .$style('Code', 'Code', '<w:shd w:val="clear" w:color="auto" w:fill="F2F2F2"/>', '<w:rFonts w:ascii="Courier New" w:hAnsi="Courier New" w:cs="Courier New"/>'.$size(9))
            .$style('Footer', 'footer', '<w:jc w:val="center"/>', $size(11))
            .$style('TOC1', 'toc 1', $toc(0, 0), $this->formal ? '<w:b/>' : '')
            .$style('TOC2', 'toc 2', $toc(284, 567))
            .$style('TOC3', 'toc 3', $toc(851, 851))
            .$style('TableofFigures', 'table of figures', $toc(0, 1418))
            .'<w:style w:type="table" w:default="1" w:styleId="TableNormal"><w:name w:val="Normal Table"/><w:tblPr><w:tblCellMar><w:left w:w="85" w:type="dxa"/><w:right w:w="85" w:type="dxa"/></w:tblCellMar></w:tblPr></w:style>';
    }

    private function numbering(): string
    {
        $level = static fn (int $index, string $format, string $text, int $left, int $hanging, string $extra = '', string $style = ''): string => "<w:lvl w:ilvl=\"{$index}\"><w:start w:val=\"1\"/><w:numFmt w:val=\"{$format}\"/>{$style}{$extra}<w:lvlText w:val=\"{$text}\"/><w:lvlJc w:val=\"left\"/><w:pPr><w:ind w:left=\"{$left}\" w:hanging=\"{$hanging}\"/></w:pPr></w:lvl>";
        $base = $this->formal ? 720 : 0;
        $bullets = $numbers = '';
        foreach ([['decimal', '%1.'], ['lowerLetter', '%2.'], ['decimal', '%3)']] as $index => [$format, $text]) {
            $left = $base + 425 * ($index + 1);
            $bullets .= $level($index, 'bullet', ['•', '–', '•'][$index], $left, 425);
            $numbers .= $level($index, $format, $text, $left, 425);
        }

        $xml = '<w:abstractNum w:abstractNumId="1"><w:multiLevelType w:val="multilevel"/>'
            .$level(0, $this->official ? 'upperRoman' : 'decimal', 'BAB %1', 0, 0, '<w:suff w:val="nothing"/>', '<w:pStyle w:val="Heading1"/>')
            .$level(1, $this->official ? 'upperLetter' : 'decimal', $this->official ? '%2.' : '%1.%2', 720, 720, '', '<w:pStyle w:val="Heading2"/>')
            .$level(2, 'decimal', $this->official ? '%3.' : '%1.%2.%3', 720, 720, '', '<w:pStyle w:val="Heading3"/>').'</w:abstractNum>'
            ."<w:abstractNum w:abstractNumId=\"2\"><w:multiLevelType w:val=\"multilevel\"/>{$bullets}</w:abstractNum>"
            ."<w:abstractNum w:abstractNumId=\"3\"><w:multiLevelType w:val=\"multilevel\"/>{$numbers}</w:abstractNum>"
            .'<w:num w:numId="1"><w:abstractNumId w:val="1"/></w:num><w:num w:numId="2"><w:abstractNumId w:val="2"/></w:num>';
        for ($index = 0; $index < $this->orderedLists; $index++) {
            $xml .= '<w:num w:numId="'.(10 + $index).'"><w:abstractNumId w:val="3"/><w:lvlOverride w:ilvl="0"><w:startOverride w:val="1"/></w:lvlOverride></w:num>';
        }

        return $xml;
    }
}
