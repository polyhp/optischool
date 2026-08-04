<?php

namespace Tests\Unit;

use App\Services\UsernameGenerator;
use PHPUnit\Framework\TestCase;

class SchoolUsernameGeneratorTest extends TestCase
{
    public function test_slug_from_school_name_normalizes_accents_and_words(): void
    {
        $generator = new UsernameGenerator();

        $this->assertSame('cspolyhp', $generator->slugFromText('CS POLY HP'));
        $this->assertSame('groupescolairelesavoir', $generator->slugFromText('Groupe Scolaire Le Savoir'));
        $this->assertSame('ecolelaique', $generator->slugFromText('École Laïque'));
    }

    public function test_person_slug_from_full_name(): void
    {
        $generator = new UsernameGenerator();

        $this->assertSame('dupontjean', $generator->slugFromText('DUPONT Jean'));
        $this->assertSame('anagomarie', $generator->slugFromText('ANAGO MARIE'));
    }

    public function test_expected_school_username_format_pattern(): void
    {
        $generator = new UsernameGenerator();
        $slug = $generator->slugFromText('CS POLY HP');

        $this->assertMatchesRegularExpression('/^cspolyhp\d{4}$/', $slug . '4821');
    }

    public function test_expected_person_username_format_pattern(): void
    {
        $generator = new UsernameGenerator();
        $slug = $generator->slugFromText('DUPONT Jean');

        $this->assertMatchesRegularExpression('/^dupontjean\d{3}$/', $slug . '427');
    }
}
