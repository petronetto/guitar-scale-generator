<?php

declare(strict_types=1);

namespace App\Tests\Domain\Fretboard;

use App\Domain\Fretboard\Tuning;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TuningTest extends TestCase
{
    #[Test]
    public function standardTuningHasSixStrings(): void
    {
        $tuning = Tuning::standard();

        $this->assertSame(6, $tuning->stringCount());
    }

    #[Test]
    public function standardTuningHasCorrectName(): void
    {
        $tuning = Tuning::standard();

        $this->assertSame('Standard', $tuning->name());
    }

    #[Test]
    public function standardTuningHasCorrectNotes(): void
    {
        $tuning = Tuning::standard();

        $this->assertSame('E', $tuning->noteAtString(1)->name());
        $this->assertSame('A', $tuning->noteAtString(2)->name());
        $this->assertSame('D', $tuning->noteAtString(3)->name());
        $this->assertSame('G', $tuning->noteAtString(4)->name());
        $this->assertSame('B', $tuning->noteAtString(5)->name());
        $this->assertSame('E', $tuning->noteAtString(6)->name());
    }

    #[Test]
    public function dropDTuningHasCorrectName(): void
    {
        $tuning = Tuning::dropD();

        $this->assertSame('Drop D', $tuning->name());
    }

    #[Test]
    public function dropDTuningHasCorrectNotes(): void
    {
        $tuning = Tuning::dropD();

        $this->assertSame('D', $tuning->noteAtString(1)->name());
        $this->assertSame('A', $tuning->noteAtString(2)->name());
        $this->assertSame('D', $tuning->noteAtString(3)->name());
        $this->assertSame('G', $tuning->noteAtString(4)->name());
        $this->assertSame('B', $tuning->noteAtString(5)->name());
        $this->assertSame('E', $tuning->noteAtString(6)->name());
    }

    #[Test]
    public function throwsExceptionForInvalidStringNumberZero(): void
    {
        $tuning = Tuning::standard();

        $this->expectException(\InvalidArgumentException::class);

        $tuning->noteAtString(0);
    }

    #[Test]
    public function throwsExceptionForInvalidStringNumberTooHigh(): void
    {
        $tuning = Tuning::standard();

        $this->expectException(\InvalidArgumentException::class);

        $tuning->noteAtString(7);
    }
}
