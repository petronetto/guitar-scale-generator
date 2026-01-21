<?php

declare(strict_types=1);

namespace App\Domain\Fretboard;

use App\Domain\Scale\Note;

final readonly class FretboardPosition
{
    private function __construct(
        private int $stringNumber,
        private int $fretNumber,
        private Note $note,
        private bool $isRoot,
        private bool $isInScale,
    ) {
    }

    public static function create(
        int $stringNumber,
        int $fretNumber,
        Note $note,
        bool $isRoot,
        bool $isInScale,
    ): self {
        return new self($stringNumber, $fretNumber, $note, $isRoot, $isInScale);
    }

    public function stringNumber(): int
    {
        return $this->stringNumber;
    }

    public function fretNumber(): int
    {
        return $this->fretNumber;
    }

    public function note(): Note
    {
        return $this->note;
    }

    public function isRoot(): bool
    {
        return $this->isRoot;
    }

    public function isInScale(): bool
    {
        return $this->isInScale;
    }
}
