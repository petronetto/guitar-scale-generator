<?php

declare(strict_types=1);

namespace App\Tests\Domain\Scale;

use App\Domain\Scale\ScaleDefinition;
use App\Domain\Scale\ScaleType;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ScaleDefinitionTest extends TestCase
{
    #[Test]
    public function creates_scale_definition_with_type(): void
    {
        $definition = ScaleDefinition::create(ScaleType::Major, [0, 2, 4, 5, 7, 9, 11]);

        $this->assertSame(ScaleType::Major, $definition->type());
    }

    #[Test]
    public function creates_scale_definition_with_intervals(): void
    {
        $definition = ScaleDefinition::create(ScaleType::Major, [0, 2, 4, 5, 7, 9, 11]);

        $intervals = $definition->intervals();

        $this->assertCount(7, $intervals);
        $this->assertSame(0, $intervals[0]->semitones());
        $this->assertSame(2, $intervals[1]->semitones());
        $this->assertSame(11, $intervals[6]->semitones());
    }

    #[Test]
    public function contains_interval_returns_true_for_existing_interval(): void
    {
        $definition = ScaleDefinition::create(ScaleType::Major, [0, 2, 4, 5, 7, 9, 11]);

        $this->assertTrue($definition->containsInterval(0));
        $this->assertTrue($definition->containsInterval(4));
        $this->assertTrue($definition->containsInterval(11));
    }

    #[Test]
    public function contains_interval_returns_false_for_non_existing_interval(): void
    {
        $definition = ScaleDefinition::create(ScaleType::Major, [0, 2, 4, 5, 7, 9, 11]);

        $this->assertFalse($definition->containsInterval(1));
        $this->assertFalse($definition->containsInterval(3));
        $this->assertFalse($definition->containsInterval(6));
    }

    #[Test]
    public function creates_pentatonic_scale_with_five_intervals(): void
    {
        $definition = ScaleDefinition::create(ScaleType::MajorPentatonic, [0, 2, 4, 7, 9]);

        $this->assertCount(5, $definition->intervals());
    }

    #[Test]
    public function creates_blues_scale_with_six_intervals(): void
    {
        $definition = ScaleDefinition::create(ScaleType::Blues, [0, 3, 5, 6, 7, 10]);

        $this->assertCount(6, $definition->intervals());
        $this->assertTrue($definition->containsInterval(6));
    }
}
