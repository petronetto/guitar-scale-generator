<?php

declare(strict_types=1);

namespace App\Service\Scale;

use App\Domain\Scale\GeneratedScale;
use App\Domain\Scale\Note;
use App\Domain\Scale\ScaleType;

final readonly class ScaleGenerator
{
    public function __construct(
        private ScaleRepository $scaleRepository,
    ) {
    }

    public function generate(Note $rootNote, ScaleType $scaleType): GeneratedScale
    {
        $definition = $this->scaleRepository->findByType($scaleType);
        $notes = [];

        foreach ($definition->intervals() as $interval) {
            $notes[] = $rootNote->transpose($interval->semitones());
        }

        return GeneratedScale::create($rootNote, $scaleType, $notes);
    }
}
