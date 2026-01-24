<?php

declare(strict_types=1);

namespace App\Tests\Domain\Scale;

use App\Domain\Scale\Note;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NoteTest extends TestCase
{
    #[Test]
    public function creates_note_from_valid_name(): void
    {
        $note = Note::fromName('C');

        $this->assertSame('C', $note->name());
        $this->assertSame(0, $note->semitoneIndex());
    }

    #[Test]
    public function normalizes_flats_to_sharps(): void
    {
        $note = Note::fromName('Bb');

        $this->assertSame('A#', $note->name());
    }

    #[Test]
    public function transposes_up_correctly(): void
    {
        $note = Note::fromName('C');
        $transposed = $note->transpose(5);

        $this->assertSame('F', $transposed->name());
    }

    #[Test]
    public function transposes_down_correctly(): void
    {
        $note = Note::fromName('C');
        $transposed = $note->transpose(-2);

        $this->assertSame('A#', $transposed->name());
    }

    #[Test]
    public function wraps_around_octave(): void
    {
        $note = Note::fromName('G');
        $transposed = $note->transpose(7);

        $this->assertSame('D', $transposed->name());
    }

    #[Test]
    #[DataProvider('allNotesProvider')]
    public function creates_all_valid_notes(string $noteName, int $expectedIndex): void
    {
        $note = Note::fromName($noteName);

        $this->assertSame($noteName, $note->name());
        $this->assertSame($expectedIndex, $note->semitoneIndex());
    }

    /** @return iterable<array{string, int}> */
    public static function allNotesProvider(): iterable
    {
        yield ['C', 0];
        yield ['C#', 1];
        yield ['D', 2];
        yield ['D#', 3];
        yield ['E', 4];
        yield ['F', 5];
        yield ['F#', 6];
        yield ['G', 7];
        yield ['G#', 8];
        yield ['A', 9];
        yield ['A#', 10];
        yield ['B', 11];
    }

    #[Test]
    public function throws_exception_for_invalid_note(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Note::fromName('X');
    }

    #[Test]
    public function equals_returns_true_for_same_note(): void
    {
        $noteOne = Note::fromName('C');
        $noteTwo = Note::fromName('C');

        $this->assertTrue($noteOne->equals($noteTwo));
    }

    #[Test]
    public function equals_returns_false_for_different_notes(): void
    {
        $noteOne = Note::fromName('C');
        $noteTwo = Note::fromName('D');

        $this->assertFalse($noteOne->equals($noteTwo));
    }
}
