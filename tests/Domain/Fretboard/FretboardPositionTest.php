<?php

declare(strict_types=1);

namespace App\Tests\Domain\Fretboard;

use App\Domain\Fretboard\FretboardPosition;
use App\Domain\Scale\Note;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class FretboardPositionTest extends TestCase
{
    #[Test]
    public function creates_position_with_all_properties(): void
    {
        $note = Note::fromName('C');
        $position = FretboardPosition::create(
            stringNumber: 3,
            fretNumber: 5,
            note: $note,
            isRoot: true,
            isInScale: true,
        );

        $this->assertSame(3, $position->stringNumber());
        $this->assertSame(5, $position->fretNumber());
        $this->assertSame('C', $position->note()->name());
        $this->assertTrue($position->isRoot());
        $this->assertTrue($position->isInScale());
    }

    #[Test]
    public function creates_non_root_position(): void
    {
        $note = Note::fromName('D');
        $position = FretboardPosition::create(
            stringNumber: 1,
            fretNumber: 10,
            note: $note,
            isRoot: false,
            isInScale: true,
        );

        $this->assertFalse($position->isRoot());
        $this->assertTrue($position->isInScale());
    }

    #[Test]
    public function creates_open_string_position(): void
    {
        $note = Note::fromName('E');
        $position = FretboardPosition::create(
            stringNumber: 1,
            fretNumber: 0,
            note: $note,
            isRoot: false,
            isInScale: true,
        );

        $this->assertSame(0, $position->fretNumber());
    }

    #[Test]
    public function preserves_note_reference(): void
    {
        $note = Note::fromName('G');
        $position = FretboardPosition::create(
            stringNumber: 4,
            fretNumber: 3,
            note: $note,
            isRoot: false,
            isInScale: true,
        );

        $this->assertTrue($note->equals($position->note()));
    }
}
