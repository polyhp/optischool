<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class UsernameGenerator
{
    /**
     * Identifiant école : nom d'établissement + suffixe numérique.
     * Ex. « CS POLY HP » → cspolyhp4821
     */
    public function generateFromSchoolName(string $schoolName): string
    {
        $base = $this->slugFromText($schoolName);
        $digitLength = max(4, (int) config('opticlass.username_suffix_digits', 4));

        return $this->appendUniqueSuffix($base, $digitLength);
    }

    /**
     * Identifiant utilisateur : nom (et prénom) + 3 chiffres, unique globalement.
     * Ex. « DUPONT Jean » → dupontjean427
     */
    public function generateFromPersonName(string $personName): string
    {
        $base = $this->slugFromText($personName);

        return $this->appendUniqueSuffix($base, 3);
    }

    /**
     * @internal Visible for testing.
     */
    public function slugFromText(string $text): string
    {
        $normalized = Str::ascii(trim($text));
        $parts = preg_split('/[^a-zA-Z0-9]+/', $normalized, -1, PREG_SPLIT_NO_EMPTY);

        if (empty($parts)) {
            return 'user';
        }

        $parts = array_map(static fn (string $part) => strtolower(substr($part, 0, 20)), $parts);

        return implode('', $parts);
    }

    private function appendUniqueSuffix(string $base, int $digitLength): string
    {
        $maxBaseLength = 50 - $digitLength;

        if ($maxBaseLength < 3) {
            $maxBaseLength = 3;
        }

        $base = substr($base, 0, $maxBaseLength);
        $max = (10 ** $digitLength) - 1;
        $min = $digitLength > 1 ? (10 ** ($digitLength - 1)) : 0;

        for ($attempt = 0; $attempt < 200; $attempt++) {
            $suffix = str_pad((string) random_int($min, $max), $digitLength, '0', STR_PAD_LEFT);
            $username = $base . $suffix;

            if (!User::withoutGlobalScopes()->where('username', $username)->exists()) {
                return $username;
            }
        }

        return $base . random_int($min, $max);
    }
}
