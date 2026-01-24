<?php

declare(strict_types=1);

namespace App\Service\Fretboard;

use App\Domain\Fretboard\FretboardPosition;
use App\Domain\Fretboard\Tuning;
use App\Domain\Scale\GeneratedScale;

final readonly class FretboardMapper
{
    private const int FRET_COUNT = 22;

    private const array FRET_MARKERS = [3, 5, 7, 9, 12, 15, 17, 19, 21];

    private const array DOUBLE_FRET_MARKERS = [12];

    /** @return list<FretboardPosition> */
    public function mapScaleToFretboard(GeneratedScale $scale, Tuning $tuning): array
    {
        $positions = [];

        for ($string = 1; $string <= $tuning->stringCount(); $string++) {
            $openNote = $tuning->noteAtString($string);

            for ($fret = 0; $fret <= self::FRET_COUNT; $fret++) {
                $noteAtPosition = $openNote->transpose($fret);
                $isInScale = $scale->containsNote($noteAtPosition);

                if ($isInScale) {
                    $positions[] = FretboardPosition::create(
                        stringNumber: $string,
                        fretNumber: $fret,
                        note: $noteAtPosition,
                        isRoot: $scale->isRootNote($noteAtPosition),
                        isInScale: true,
                    );
                }
            }
        }

        return $positions;
    }

    public function fretCount(): int
    {
        return self::FRET_COUNT;
    }

    /** @return list<int> */
    public function fretMarkers(): array
    {
        return self::FRET_MARKERS;
    }

    /** @return list<int> */
    public function doubleFretMarkers(): array
    {
        return self::DOUBLE_FRET_MARKERS;
    }
}
