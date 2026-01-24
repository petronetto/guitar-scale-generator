<?php

declare(strict_types=1);

namespace App\Domain\Scale;

final readonly class Interval
{
    private const int MIN_SEMITONES = 0;
    private const int MAX_SEMITONES = 11;

    private function __construct(
        private int $semitones,
    ) {
        if ($semitones < self::MIN_SEMITONES || $semitones > self::MAX_SEMITONES) {
            throw new \InvalidArgumentException(
                "Interval must be between " . self::MIN_SEMITONES . " and " . self::MAX_SEMITONES . " semitones"
            );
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
