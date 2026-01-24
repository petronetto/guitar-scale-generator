<?php

declare(strict_types=1);

namespace App\Domain\Fretboard;

use App\Domain\Scale\Note;
use InvalidArgumentException;

final readonly class Tuning
{
    /** @param list<Note> $stringNotes */
    private function __construct(
        private string $name,
        private array $stringNotes,
    ) {
    }

    public static function standard(): self
    {
        return new self('Standard', [
            Note::fromName('E'),  // String 6 (low)
            Note::fromName('A'),  // String 5
            Note::fromName('D'),  // String 4
            Note::fromName('G'),  // String 3
            Note::fromName('B'),  // String 2
            Note::fromName('E'),  // String 1 (high)
        ]);
    }

    public static function dropD(): self
    {
        return new self('Drop D', [
            Note::fromName('D'),  // String 6 (low)
            Note::fromName('A'),  // String 5
            Note::fromName('D'),  // String 4
            Note::fromName('G'),  // String 3
            Note::fromName('B'),  // String 2
            Note::fromName('E'),  // String 1 (high)
        ]);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function noteAtString(int $stringNumber): Note
    {
        $index = $stringNumber - 1;

        if ($index < 0 || $index >= count($this->stringNotes)) {
            throw new InvalidArgumentException("Invalid string number: {$stringNumber}");
        }

        return $this->stringNotes[$index];
    }

    public function stringCount(): int
    {
        return count($this->stringNotes);
    }
}
