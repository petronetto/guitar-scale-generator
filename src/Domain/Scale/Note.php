<?php

declare(strict_types=1);

namespace App\Domain\Scale;

use InvalidArgumentException;

final readonly class Note
{
    private const array NOTES = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];

    private const int SEMITONES_IN_OCTAVE = 12;

    private function __construct(
        private string $name,
        private int $semitoneIndex,
    ) {
    }

    public static function fromName(string $name): self
    {
        $normalizedName = self::normalizeName($name);
        $index = array_search($normalizedName, self::NOTES, true);

        if (false === $index) {
            throw new InvalidArgumentException("Invalid note name: {$name}");
        }

        return new self($normalizedName, $index);
    }

    public static function fromSemitoneIndex(int $index): self
    {
        $normalizedIndex = self::normalizeIndex($index);

        return new self(self::NOTES[$normalizedIndex], $normalizedIndex);
    }

    public function transpose(int $semitones): self
    {
        $newIndex = self::normalizeIndex($this->semitoneIndex + $semitones);

        return new self(self::NOTES[$newIndex], $newIndex);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function semitoneIndex(): int
    {
        return $this->semitoneIndex;
    }

    public function equals(self $other): bool
    {
        return $this->semitoneIndex === $other->semitoneIndex;
    }

    /** @return list<string> */
    public static function allNoteNames(): array
    {
        return self::NOTES;
    }

    private static function normalizeName(string $name): string
    {
        $name = strtoupper(trim($name));

        $flatToSharp = [
            'DB' => 'C#',
            'EB' => 'D#',
            'FB' => 'E',
            'GB' => 'F#',
            'AB' => 'G#',
            'BB' => 'A#',
            'CB' => 'B',
        ];

        return $flatToSharp[$name] ?? $name;
    }

    private static function normalizeIndex(int $index): int
    {
        return (($index % self::SEMITONES_IN_OCTAVE) + self::SEMITONES_IN_OCTAVE) % self::SEMITONES_IN_OCTAVE;
    }
}
