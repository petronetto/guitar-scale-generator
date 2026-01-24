<?php

declare(strict_types=1);

namespace App\Tests\Domain\Scale;

use App\Domain\Scale\Interval;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class IntervalTest extends TestCase
{
    #[Test]
    public function createsIntervalWithValidSemitones(): void
    {
        $interval = Interval::create(5);

        $this->assertSame(5, $interval->semitones());
    }

    #[Test]
    public function createsIntervalWithZeroSemitones(): void
    {
        $interval = Interval::create(0);

        $this->assertSame(0, $interval->semitones());
    }

    #[Test]
    public function createsIntervalWithMaxSemitones(): void
    {
        $interval = Interval::create(11);

        $this->assertSame(11, $interval->semitones());
    }

    #[Test]
    public function throwsExceptionForNegativeSemitones(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Interval::create(-1);
    }

    #[Test]
    public function throwsExceptionForSemitonesAboveMax(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Interval::create(12);
    }

    #[Test]
    public function equalsReturnsTrueForSameInterval(): void
    {
        $intervalOne = Interval::create(5);
        $intervalTwo = Interval::create(5);

        $this->assertTrue($intervalOne->equals($intervalTwo));
    }

    #[Test]
    public function equalsReturnsFalseForDifferentIntervals(): void
    {
        $intervalOne = Interval::create(5);
        $intervalTwo = Interval::create(7);

        $this->assertFalse($intervalOne->equals($intervalTwo));
    }

    #[Test]
    #[DataProvider('validIntervalsProvider')]
    public function createsAllValidIntervals(int $semitones): void
    {
        $interval = Interval::create($semitones);

        $this->assertSame($semitones, $interval->semitones());
    }

    /** @return iterable<array{int}> */
    public static function validIntervalsProvider(): iterable
    {
        for ($i = 0; $i <= 11; $i++) {
            yield [$i];
        }
    }
}
