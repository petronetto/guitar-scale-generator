<?php

declare(strict_types=1);

namespace App\Domain\Scale;

enum ScaleType: string
{
    case Major = 'major';
    case Minor = 'minor';
    case MajorPentatonic = 'major_pentatonic';
    case MinorPentatonic = 'minor_pentatonic';
    case Blues = 'blues';
    case Dorian = 'dorian';
    case Phrygian = 'phrygian';
    case Lydian = 'lydian';
    case Mixolydian = 'mixolydian';
    case Locrian = 'locrian';
    case HarmonicMinor = 'harmonic_minor';
    case MelodicMinor = 'melodic_minor';

    public function displayName(): string
    {
        return match ($this) {
            self::Major => 'Major',
            self::Minor => 'Minor (Natural)',
            self::MajorPentatonic => 'Major Pentatonic',
            self::MinorPentatonic => 'Minor Pentatonic',
            self::Blues => 'Blues',
            self::Dorian => 'Dorian',
            self::Phrygian => 'Phrygian',
            self::Lydian => 'Lydian',
            self::Mixolydian => 'Mixolydian',
            self::Locrian => 'Locrian',
            self::HarmonicMinor => 'Harmonic Minor',
            self::MelodicMinor => 'Melodic Minor',
        };
    }
}
