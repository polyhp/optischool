<?php

namespace App\Services;

use App\Models\AnneeScolaire;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SchoolYearService
{
    public static function activeYearLibelleFromDb(): ?string
    {
        $setting = Setting::first();

        if (!$setting) {
            return null;
        }

        $value = $setting->getAttributes()['currentY'] ?? null;

        return ($value !== null && $value !== '') ? (string) $value : null;
    }

    public static function resolveYearIdFromLibelle(string $libelle, ?int $ecoleId = null): ?int
    {
        $ecoleId ??= Auth::user()?->ecole_id;

        $query = AnneeScolaire::where('libelle', $libelle);
        if ($ecoleId) {
            $query->where('ecole_id', $ecoleId);
        }

        return $query->value('IdAnneeScolaire');
    }

    public static function activeYearIdFromDb(): ?int
    {
        $libelle = self::activeYearLibelleFromDb();

        if (!$libelle) {
            return null;
        }

        if (ctype_digit((string) $libelle)) {
            return (int) $libelle;
        }

        return self::resolveYearIdFromLibelle($libelle);
    }

    public static function sessionYearId(): ?int
    {
        $sessionYear = session('active_annee_id');

        if ($sessionYear !== null) {
            return (int) $sessionYear;
        }

        return self::activeYearIdFromDb();
    }

    public static function sessionYearIdOrDefault(int $default = 1): int
    {
        return self::sessionYearId() ?? $default;
    }

    public static function isViewingInactiveYear(): bool
    {
        $dbYear = self::activeYearIdFromDb();
        $sessionYear = self::sessionYearId();

        if ($dbYear === null || $sessionYear === null) {
            return false;
        }

        return $dbYear !== $sessionYear;
    }

    public static function syncSessionToActiveYear(): void
    {
        $dbYear = self::activeYearIdFromDb();

        if ($dbYear !== null) {
            session(['active_annee_id' => $dbYear]);
        }
    }

    public static function setActiveYear(AnneeScolaire $annee): void
    {
        $settings = Setting::first();

        if ($settings) {
            $settings->update(['currentY' => $annee->libelle]);
        } else {
            Setting::create([
                'ecole_id' => $annee->ecole_id,
                'currentY' => $annee->libelle,
            ]);
        }

        session(['active_annee_id' => $annee->IdAnneeScolaire]);
    }

    public static function activeAnnee(): ?AnneeScolaire
    {
        $yearId = self::activeYearIdFromDb();

        return $yearId ? AnneeScolaire::find($yearId) : null;
    }
}
