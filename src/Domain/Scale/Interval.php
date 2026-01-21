<?php

declare(strict_types=1);

namespace App\Domain\Scale;

final readonly class Interval
{
    private function __construct(
        private int $semitones,
    ) {
        if ($semitones < 0 || $semitones > 11) {
            throw new \InvalidArgumentException("Interval must be between 0 and 11 semitones");
        }
    }

    public static function create(int $semitones): self
    {
        return new self($semitones);
    }

    public function semitones(): int
    {
        return $this->semitones;
    }

    public function equals(self $other): bool
    {
        return $this->semitones === $other->semitones;
    }
}
