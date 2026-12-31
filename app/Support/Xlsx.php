<?php

namespace App\Support;

/**
 * Writes a small right-to-left .xlsx workbook without extra packages or PHP extensions.
 *
 * Text is stored as inline strings, so a value that starts with "=" is never run as a formula.
 * A sheet is ['name' => string, 'columns' => [heading => text|number|money|date], 'rows' => iterable, 'totals' => [label => amount]].
 */
class Xlsx
{
    private const STYLE = ['text' => 0, 'number' => 0, 'header' => 1, 'money' => 2, 'date' => 3, 'total' => 4, 'total-money' => 5];

    private const NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    public static function build(array $sheets): string
    {
        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $types = $list = $links = '';
        $files = [];
        foreach (array_values($sheets) as $index => $sheet) {
            $id = $index + 1;
            $types .= '<Override PartName="/xl/worksheets/sheet'.$id.'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $list .= '<sheet name="'.self::escape($sheet['name']).'" sheetId="'.$id.'" r:id="rId'.$id.'"/>';
            $links .= '<Relationship Id="rId'.$id.'" Type="'.self::REL.'/worksheet" Target="worksheets/sheet'.$id.'.xml"/>';
            $files['xl/worksheets/sheet'.$id.'.xml'] = $head.self::sheet($sheet);
        }
        $package = 'http://schemas.openxmlformats.org/package/2006';

        return self::zip([
            '[Content_Types].xml' => $head.'<Types xmlns="'.$package.'/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'.$types.'</Types>',
            '_rels/.rels' => $head.'<Relationships xmlns="'.$package.'/relationships"><Relationship Id="rId1" Type="'.self::REL.'/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => $head.'<workbook xmlns="'.self::NS.'" xmlns:r="'.self::REL.'"><sheets>'.$list.'</sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => $head.'<Relationships xmlns="'.$package.'/relationships">'.$links.'<Relationship Id="rId'.(count($sheets) + 1).'" Type="'.self::REL.'/styles" Target="styles.xml"/></Relationships>',
            'xl/styles.xml' => $head.self::styles(),
        ] + $files);
    }

    private static function sheet(array $sheet): string
    {
        $types = array_values($sheet['columns']);
        $widths = '';
        foreach ($types as $index => $type) {
            $width = ['number' => 9, 'money' => 14, 'date' => 14, 'text' => 26][$type];
            $widths .= '<col min="'.($index + 1).'" max="'.($index + 1).'" width="'.$width.'" customWidth="1"/>';
        }
        $line = 1;
        $rows = self::row($line++, array_keys($sheet['columns']), array_fill(0, count($types), 'header'));
        foreach ($sheet['rows'] as $row) {
            $rows .= self::row($line++, $row, $types);
        }
        // The first column is narrow, so totals start in the second one.
        foreach ($sheet['totals'] ?? [] as $label => $amount) {
            $rows .= self::row($line++, [null, $label, $amount], ['text', 'total', 'total-money']);
        }

        return '<worksheet xmlns="'.self::NS.'"><sheetPr><pageSetUpPr fitToPage="1"/></sheetPr><sheetViews><sheetView rightToLeft="1" workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>'.$widths.'</cols><sheetData>'.$rows.'</sheetData><pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/></worksheet>';
    }

    private static function row(int $line, array $values, array $types): string
    {
        $cells = '';
        foreach (array_values($values) as $index => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            $type = $types[$index];
            $place = ' r="'.chr(65 + $index).$line.'" s="'.self::STYLE[$type].'"';
            $cells .= match ($type) {
                'number', 'money', 'total-money' => '<c'.$place.'><v>'.(0 + $value).'</v></c>',
                // Excel counts days from 1899-12-30.
                'date' => '<c'.$place.'><v>'.(int) round((strtotime($value.' UTC') - strtotime('1899-12-30 UTC')) / 86400).'</v></c>',
                default => '<c'.$place.' t="inlineStr"><is><t xml:space="preserve">'.self::escape((string) $value).'</t></is></c>',
            };
        }

        return '<row r="'.$line.'">'.$cells.'</row>';
    }

    private static function styles(): string
    {
        $format = fn (int $number, int $font = 0, int $fill = 0) => '<xf numFmtId="'.$number.'" fontId="'.$font.'" fillId="'.$fill.'" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1"/>';

        return '<styleSheet xmlns="'.self::NS.'"><numFmts count="1"><numFmt numFmtId="164" formatCode="yyyy\-mm\-dd"/></numFmts>'
            .'<fonts count="3"><font><sz val="11"/><name val="Arial"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Arial"/></font><font><b/><sz val="11"/><name val="Arial"/></font></fonts>'
            .'<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF14654F"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE7F4ED"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="6">'.$format(0).$format(0, 1, 2).$format(4).$format(164).$format(0, 2, 3).$format(4, 2, 3).'</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }

    private static function escape(string $text): string
    {
        // XML 1.0 does not allow most control characters.
        return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $text), ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** ZIP container, compressed when the zlib extension is available. */
    private static function zip(array $files): string
    {
        $body = $directory = '';
        foreach ($files as $name => $content) {
            $packed = function_exists('gzdeflate') ? gzdeflate($content) : $content;
            $method = function_exists('gzdeflate') ? 8 : 0;
            // version, flags, method, time, date (1980-01-01), checksum, sizes, name length, extra length
            $meta = pack('vvvvvVVVvv', 20, 0, $method, 0, 33, crc32($content), strlen($packed), strlen($content), strlen($name), 0);
            $directory .= "PK\x01\x02".pack('v', 20).$meta.pack('vvvVV', 0, 0, 0, 0, strlen($body)).$name;
            $body .= "PK\x03\x04".$meta.$name.$packed;
        }

        return $body.$directory."PK\x05\x06".pack('vvvvVVv', 0, 0, count($files), count($files), strlen($directory), strlen($body), 0);
    }
}
