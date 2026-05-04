<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;

class QrCodeService
{
    /**
     * SVG data URI — walang PHP GD requirement (OK sa default na XAMPP).
     */
    public function dataUriForText(string $text): string
    {
        $result = (new Builder(writer: new SvgWriter()))->build(
            data: $text,
            size: 240,
            margin: 10,
        );

        return $result->getDataUri();
    }
}
