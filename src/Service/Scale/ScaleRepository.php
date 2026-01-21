<?php

declare(strict_types=1);

namespace App\Service\Scale;

use App\Domain\Scale\ScaleDefinition;
use App\Domain\Scale\ScaleType;

final class ScaleRepository
{
    /** @var array<string, ScaleDefinition> */
    private array $scales;

    public function __construct()
    {
        $this->initializeScales();
    }

    public function findByType(ScaleType $type): ScaleDefinition
    {
        return $this->scales[$type->value];
    }

    /** @return list<ScaleDefinition> */
    public function findAll(): array
    {
        return array_values($this->scales);
    }

    private function initializeScales(): void
    {
        $scalePatterns = [
            ScaleType::Major->value => [0, 2, 4, 5, 7, 9, 11],
            ScaleType::Minor->value => [0, 2, 3, 5, 7, 8, 10],
            ScaleType::MajorPentatonic->value => [0, 2, 4, 7, 9],
            ScaleType::MinorPentatonic->value => [0, 3, 5, 7, 10],
            ScaleType::Blues->value => [0, 3, 5, 6, 7, 10],
            ScaleType::Dorian->value => [0, 2, 3, 5, 7, 9, 10],
            ScaleType::Phrygian->value => [0, 1, 3, 5, 7, 8, 10],
            ScaleType::Lydian->value => [0, 2, 4, 6, 7, 9, 11],
            ScaleType::Mixolydian->value => [0, 2, 4, 5, 7, 9, 10],
            ScaleType::Locrian->value => [0, 1, 3, 5, 6, 8, 10],
            ScaleType::HarmonicMinor->value => [0, 2, 3, 5, 7, 8, 11],
            ScaleType::MelodicMinor->value => [0, 2, 3, 5, 7, 9, 11],
        ];

        foreach ($scalePatterns as $typeValue => $intervals) {
            $type = ScaleType::from($typeValue);
            $this->scales[$typeValue] = ScaleDefinition::create($type, $intervals);
        }
    }
}
