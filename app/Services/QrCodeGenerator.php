<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Writer;

class QrCodeGenerator
{
    /**
     * Render a QR code as a base64 PNG data URI that can be embedded in HTML/PDF.
     */
    public function dataUri(string $content, int $size = 240, int $margin = 1): string
    {
        $writer = new Writer(
            new GDLibRenderer(size: $size, margin: $margin),
        );

        $png = $writer->writeString($content, ecLevel: ErrorCorrectionLevel::M());

        return 'data:image/png;base64,'.base64_encode($png);
    }
}
