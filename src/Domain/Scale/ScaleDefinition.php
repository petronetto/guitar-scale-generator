<?php

declare(strict_types=1);

namespace App\Domain\Scale;

final readonly class ScaleDefinition
{
    /** @param list<Interval> $intervals */
    private function __construct(
        private ScaleType $type,
        private array $intervals,
    ) {
    }

    /** @param list<int> $semitones */
    public static function create(ScaleType $type, array $semitones): self
    {
        $intervals = array_map(
            static fn (int $s): Interval => Interval::create($s),
            $semitones,
        );

        return new self($type, $intervals);
    }

    public function type(): ScaleType
    {
        return $this->type;
    }

    /** @return list<Interval> */
    public function intervals(): array
    {
        return $this->intervals;
    }

    public function containsInterval(int $semitones): bool
    {
        foreach ($this->intervals as $interval) {
            if ($interval->semitones() === $semitones) {
                return true;
            }
        }

        return false;
    }
}
