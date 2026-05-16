<?php
// Minimal PDF generator for structured weather reports
class PdfGenerator {
    private $width = 595;
    private $height = 842;
    private $content = '';
    private $textColor = [0, 0, 0];
    private $fillColor = [1, 1, 1];
    private $drawColor = [0, 0, 0];
    private $fontSize = 12;

    public function setTextColor(float $r, float $g, float $b) {
        $this->textColor = [$r, $g, $b];
    }

    public function setFillColor(float $r, float $g, float $b) {
        $this->fillColor = [$r, $g, $b];
    }

    public function setDrawColor(float $r, float $g, float $b) {
        $this->drawColor = [$r, $g, $b];
    }

    public function setFontSize(float $size) {
        $this->fontSize = $size;
    }

    public function addText(float $x, float $y, string $text) {
        $text = $this->escape($text);
        list($r, $g, $b) = $this->textColor;
        $this->content .= sprintf("%.2F %.2F %.2F rg BT /F1 %.2F Tf %.2F %.2F Td (%s) Tj ET\n", $r, $g, $b, $this->fontSize, $x, $this->height - $y, $text);
    }

    public function addParagraph(float $x, float $y, string $text, float $maxWidth) {
        $words = preg_split('/\s+/', $text);
        $line = '';
        $currentY = $y;
        foreach ($words as $word) {
            $testLine = trim($line . ' ' . $word);
            if ($this->getTextWidth($testLine) > $maxWidth && $line !== '') {
                $this->addText($x, $currentY, trim($line));
                $line = $word;
                $currentY += $this->fontSize + 4;
            } else {
                $line = $testLine;
            }
        }
        if ($line !== '') {
            $this->addText($x, $currentY, trim($line));
        }
    }

    public function addRect(float $x, float $y, float $w, float $h, bool $fill = true, bool $stroke = true) {
        $y = $this->height - $y - $h;
        list($fr, $fg, $fb) = $this->fillColor;
        list($sr, $sg, $sb) = $this->drawColor;
        $operator = '';
        if ($fill && $stroke) {
            $operator = 'B';
        } elseif ($fill) {
            $operator = 'f';
        } elseif ($stroke) {
            $operator = 'S';
        }
        if ($fill) {
            $this->content .= sprintf("%.2F %.2F %.2F rg ", $fr, $fg, $fb);
        }
        if ($stroke) {
            $this->content .= sprintf("%.2F %.2F %.2F RG ", $sr, $sg, $sb);
        }
        $this->content .= sprintf("%.2F %.2F %.2F %.2F re %s\n", $x, $y, $w, $h, $operator);
    }

    public function addLine(float $x1, float $y1, float $x2, float $y2) {
        $y1 = $this->height - $y1;
        $y2 = $this->height - $y2;
        list($sr, $sg, $sb) = $this->drawColor;
        $this->content .= sprintf("%.2F %.2F %.2F RG %.2F %.2F m %.2F %.2F l S\n", $sr, $sg, $sb, $x1, $y1, $x2, $y2);
    }

    public function addCircle(float $cx, float $cy, float $r, bool $fill = false) {
        $k = 0.5522847498;
        $ox = $r * $k;
        $y = $this->height - $cy;
        $x = $cx;
        $this->content .= sprintf(
            "%.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %s\n",
            $x + $r, $y,
            $x + $r, $y + $ox, $x + $ox, $y + $r, $x, $y + $r,
            $x - $ox, $y + $r, $x - $r, $y + $ox, $x - $r, $y,
            $x - $r, $y - $ox, $x - $ox, $y - $r, $x, $y - $r,
            $x + $ox, $y - $r, $x + $r, $y - $ox, $x + $r, $y,
            $fill ? 'f' : 'S'
        );
    }

    public function drawWeatherIcon(string $condition, float $x, float $y, float $size) {
        $center = $size / 2;
        $this->setDrawColor(0.2, 0.35, 0.65);
        $this->setFillColor(0.95, 0.96, 0.98);
        $this->addRect($x, $y, $size, $size, true, false);
        $this->setDrawColor(0.13, 0.24, 0.52);
        $iconX = $x + 10;
        $iconY = $y + 10;

        switch (strtolower($condition)) {
            case 'rain':
            case 'drizzle':
            case 'thunderstorm':
                $this->addCircle($iconX + 20, $iconY + 16, 12, true);
                $this->setDrawColor(0.1, 0.4, 0.7);
                $this->addLine($iconX + 16, $iconY + 36, $iconX + 16, $iconY + 54);
                $this->addLine($iconX + 24, $iconY + 36, $iconX + 24, $iconY + 54);
                $this->addLine($iconX + 32, $iconY + 36, $iconX + 32, $iconY + 54);
                break;
            case 'clouds':
            case 'mist':
            case 'fog':
                $this->addCircle($iconX + 18, $iconY + 20, 12, true);
                $this->addCircle($iconX + 30, $iconY + 20, 10, true);
                $this->addRect($iconX + 10, $iconY + 20, 30, 12, true, false);
                break;
            case 'snow':
                $this->addCircle($iconX + 20, $iconY + 18, 10, true);
                $this->addLine($iconX + 20, $iconY + 8, $iconX + 20, $iconY + 28);
                $this->addLine($iconX + 10, $iconY + 18, $iconX + 30, $iconY + 18);
                break;
            default:
                $this->addCircle($iconX + 20, $iconY + 20, 12, true);
                for ($i = 0; $i < 8; $i++) {
                    $angle = $i * pi() / 4;
                    $startX = $iconX + 20 + cos($angle) * 16;
                    $startY = $iconY + 20 + sin($angle) * 16;
                    $endX = $iconX + 20 + cos($angle) * 24;
                    $endY = $iconY + 20 + sin($angle) * 24;
                    $this->addLine($startX, $startY, $endX, $endY);
                }
                break;
        }
    }

    private function escape(string $text): string {
        $text = utf8_decode($text);
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        return $text;
    }

    private function getTextWidth(string $text): float {
        // approximate width in points
        return strlen(utf8_decode($text)) * ($this->fontSize * 0.5);
    }

    public function output(string $filename) {
        $stream = $this->content;
        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 $this->width $this->height] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n";
        $objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
        $objects[] = "5 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream\nendobj\n";

        $offsets = [];
        $pdf = "%PDF-1.4\n";
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xref = "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $xref .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= $xref;
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . strlen($pdf) . "\n%%EOF";

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
        echo $pdf;
        exit;
    }
}
?>