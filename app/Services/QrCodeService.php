<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public function renderSvg(string $payload, bool $withXmlHeader = false): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => false,
            'eccLevel' => EccLevel::M,
            'addQuietzone' => true,
            'quietzoneSize' => 2,
            'svgAddXmlHeader' => $withXmlHeader,
            'drawLightModules' => false,
            'cssClass' => 'catcare-qr-svg',
        ]);

        return (string) (new QRCode($options))->render($payload);
    }
}
