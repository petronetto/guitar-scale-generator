<?php

declare(strict_types=1);

namespace App\Service\Fretboard;

use App\Domain\Fretboard\FretboardPosition;
use App\Domain\Fretboard\Tuning;
use App\Domain\Scale\GeneratedScale;
use App\Domain\Scale\Note;

final class FretboardMapper
{
    private const int FRET_COUNT = 22;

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
        return [3, 5, 7, 9, 12, 15, 17, 19, 21];
    }

    /** @return list<int> */
    public function doubleFretMarkers(): array
    {
        return [12];
    }

    public function noteAtPosition(int $stringNumber, int $fret, Tuning $tuning): Note
    {
        $openNote = $tuning->noteAtString($stringNumber);

        return $openNote->transpose($fret);
    }
}
