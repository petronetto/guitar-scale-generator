<?php

declare(strict_types=1);

namespace App\Domain\Scale;

final readonly class GeneratedScale
{
    /** @param list<Note> $notes */
    private function __construct(
        private Note $rootNote,
        private ScaleType $type,
        private array $notes,
    ) {
    }

    /** @param list<Note> $notes */
    public static function create(Note $rootNote, ScaleType $type, array $notes): self
    {
        return new self($rootNote, $type, $notes);
    }

    public function rootNote(): Note
    {
        return $this->rootNote;
    }

    public function type(): ScaleType
    {
        return $this->type;
    }

    /** @return list<Note> */
    public function notes(): array
    {
        return $this->notes;
    }

    public function containsNote(Note $note): bool
    {
        foreach ($this->notes as $scaleNote) {
            if ($scaleNote->equals($note)) {
                return true;
            }
        }

        return false;
    }

    public function isRootNote(Note $note): bool
    {
        return $this->rootNote->equals($note);
    }
}
