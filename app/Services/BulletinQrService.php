<?php

namespace App\Services;

use Illuminate\Support\Facades\URL;

class BulletinQrService
{
    public function verificationUrl(int $inscriptionId): string
    {
        return URL::signedRoute(
            'notes.bulletin.verify',
            ['inscription' => $inscriptionId],
            now()->addYears(10)
        );
    }

    public function qrCodeDataUri(string $content, int $size = 180): string
    {
        $endpoint = 'https://api.qrserver.com/v1/create-qr-code/?' . http_build_query([
            'size' => $size . 'x' . $size,
            'data' => $content,
            'margin' => 8,
        ]);

        $context = stream_context_create([
            'http' => [
                'timeout' => 8,
                'user_agent' => 'OptiSchool Bulletin Generator',
            ],
        ]);

        $imageData = @file_get_contents($endpoint, false, $context);

        if ($imageData === false) {
            return $this->fallbackDataUri();
        }

        return 'data:image/png;base64,' . base64_encode($imageData);
    }

    protected function fallbackDataUri(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="180" height="180" viewBox="0 0 180 180">'
            . '<rect width="180" height="180" fill="#f8fafc"/>'
            . '<text x="90" y="90" text-anchor="middle" font-size="12" fill="#64748b">QR Code</text>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
