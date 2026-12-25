<?php

namespace App\Services\Documents;

/**
 * SimplePdfGenerator builds a minimal PDF from plain text without external libs.
 */
class SimplePdfGenerator
{
    public function renderMarkdown(string $markdown, string $title = 'Document'): string
    {
        $text = $this->markdownToText($markdown);

        return $this->renderTextAsPdf($text, $title);
    }

    private function markdownToText(string $markdown): string
    {
        $text = preg_replace('/^\\s*#+\\s?/m', '', $markdown);
        $text = preg_replace('/\\*\\*(.*?)\\*\\*/', '$1', $text);
        $text = preg_replace('/\\*(.*?)\\*/', '$1', $text);
        $text = trim($text ?? '');

        return wordwrap($text, 90, "\n", true);
    }

    private function renderTextAsPdf(string $text, string $title): string
    {
        $lines = preg_split("/\\r?\\n/", $text);

        $content = "BT\n/F1 12 Tf\n50 750 Td\n";
        foreach ($lines as $index => $line) {
            $content .= '(' . $this->escapePdfText($line) . ") Tj\n";
            if ($index < count($lines) - 1) {
                $content .= "0 -14 Td\n";
            }
        }
        $content .= "ET";

        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj";
        $objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj";
        $objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj";
        $objects[] = "5 0 obj\n<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream\nendobj";

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj . "\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private function escapePdfText(string $text): string
    {
        $text = str_replace('\\', '\\\\', $text);
        $text = str_replace('(', '\\(', $text);
        $text = str_replace(')', '\\)', $text);

        return $text;
    }
}
