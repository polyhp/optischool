<?php

namespace App\Services;

/**
 * @deprecated Use UsernameGenerator instead.
 */
class SchoolUsernameGenerator extends UsernameGenerator
{
    public function slugFromSchoolName(string $schoolName): string
    {
        return $this->slugFromText($schoolName);
    }
}
