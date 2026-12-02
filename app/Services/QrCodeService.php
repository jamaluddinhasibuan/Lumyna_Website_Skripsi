<?php

namespace App\Services;

use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode as EndroidQrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use SimpleSoftwareIO\QrCode\Facades\QrCode as SimpleQrCode;

/**
 * Pembungkus dua library QR Code yang dibandingkan pada uji keterbacaan:
 * - simple  : simplesoftwareio/simple-qrcode
 * - endroid : endroid/qr-code
 * Library aktif diatur lewat QR_LIBRARY di file .env.
 */
class QrCodeService
{
    public const LIBRARIES = [
        'simple' => 'Simple QrCode',
        'endroid' => 'Endroid QrCode',
    ];

    public static function aktif(): string
    {
        $lib = config('services.qr_library', 'simple');

        return array_key_exists($lib, self::LIBRARIES) ? $lib : 'simple';
    }

    public function svg(string $data, int $size = 240, ?string $library = null): string
    {
        $library ??= self::aktif();

        if ($library === 'endroid') {
            $qr = EndroidQrCode::create($data)
                ->setSize($size)
                ->setMargin(8)
                ->setErrorCorrectionLevel(ErrorCorrectionLevel::Medium);

            return (new SvgWriter())->write($qr, null, null, [SvgWriter::WRITER_OPTION_EXCLUDE_XML_DECLARATION => true])->getString();
        }

        return (string) SimpleQrCode::format('svg')
            ->size($size)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($data);
    }

    /** PNG memakai Endroid (berbasis GD), karena PNG Simple QrCode butuh ekstensi Imagick. */
    public function png(string $data, int $size = 600): string
    {
        $qr = EndroidQrCode::create($data)
            ->setSize($size)
            ->setMargin(20)
            ->setErrorCorrectionLevel(ErrorCorrectionLevel::Medium);

        return (new PngWriter())->write($qr)->getString();
    }
}
