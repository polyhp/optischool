<?php

namespace App\Services;

use App\Models\CalculMontant;
use App\Models\Inscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use ZipArchive;

class BulletinPdfService
{
    public function __construct(
        protected BulletinCalculator $calculator,
        protected BulletinQrService $qrService
    ) {}

    public function isTuitionPaid(int $inscriptionId): bool
    {
        $calc = CalculMontant::where('IdInscription', $inscriptionId)->first();
        if (!$calc) {
            $calc = CalculMontant::recalculate($inscriptionId);
        }

        return $calc && (float) $calc->reste_total <= 0;
    }

    public function canUserDownload(?\App\Models\User $user, int $inscriptionId): bool
    {
        if ($user && $user->role === 'parent') {
            return $this->isTuitionPaid($inscriptionId);
        }

        return true;
    }

    public function canSendToParent(int $inscriptionId): bool
    {
        return $this->isTuitionPaid($inscriptionId);
    }

    public function prepareViewData(int $inscriptionId, ?int $evaluationTypeId = null): array
    {
        $data = $this->calculator->compileSingleBulletin($inscriptionId, $evaluationTypeId);
        $verifyUrl = $this->qrService->verificationUrl($inscriptionId);

        $data['verifyUrl'] = $verifyUrl;
        $data['qrCodeDataUri'] = $this->qrService->qrCodeDataUri($verifyUrl);
        $data['logoDataUri'] = $this->resolveLogoDataUri($data['ecole']?->logo);

        return $data;
    }

    public function makePdf(int $inscriptionId, ?int $evaluationTypeId = null)
    {
        return Pdf::loadView('notes.bulletin_pdf', $this->prepareViewData($inscriptionId, $evaluationTypeId))
            ->setPaper('a4', 'portrait');
    }

    public function downloadFilename(array $data): string
    {
        $name = Str::slug($data['student']->NomApprenant . '_' . $data['student']->PrenomApprenant, '_');
        $evalName = isset($data['typeEvaluation']) && $data['typeEvaluation']
            ? '_' . Str::slug($data['typeEvaluation']->libelle_type_evaluation, '_')
            : '';

        return 'bulletin_' . $name . $evalName . '.pdf';
    }

    /**
     * @return array{path: string, filename: string, skipped: array<int, string>}
     */
    public function createClassZip(int $classeId, ?int $evaluationTypeId = null): array
    {
        $bulletins = $this->calculator->compileClassBulletins($classeId, $evaluationTypeId);
        $tempDir = storage_path('app/temp/bulletins_' . uniqid());
        File::ensureDirectoryExists($tempDir);

        $zipPath = $tempDir . '.zip';
        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $added = 0;
        $skipped = [];

        foreach ($bulletins as $row) {
            $inscriptionId = $row['inscription']->IdInscription;

            if ($row['general_average'] === null) {
                $skipped[] = $row['student']->NomApprenant . ' ' . $row['student']->PrenomApprenant . ' (sans notes)';
                continue;
            }

            $data = $this->prepareViewData($inscriptionId, $evaluationTypeId);
            $pdfContent = Pdf::loadView('notes.bulletin_pdf', $data)->output();
            $filename = $this->downloadFilename($data);
            $zip->addFromString($filename, $pdfContent);
            $added++;
        }

        $zip->close();

        if ($added === 0) {
            @unlink($zipPath);
            File::deleteDirectory($tempDir);

            throw new \RuntimeException('Aucun bulletin disponible au téléchargement (notes manquantes).');
        }

        $evalSuffix = $evaluationTypeId ? '_type_' . $evaluationTypeId : '';

        return [
            'path' => $zipPath,
            'filename' => 'bulletins_classe_' . $classeId . $evalSuffix . '_' . date('Ymd_His') . '.zip',
            'skipped' => $skipped,
        ];
    }

    protected function resolveLogoDataUri(?string $logoPath): ?string
    {
        if (!$logoPath) {
            return null;
        }

        $fullPath = public_path('storage/' . $logoPath);
        if (!is_file($fullPath)) {
            return null;
        }

        $mime = mime_content_type($fullPath) ?: 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullPath));
    }
}
