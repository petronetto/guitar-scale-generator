<?php

declare(strict_types=1);

namespace App\Tests\Service\Fretboard;

use App\Domain\Fretboard\Tuning;
use App\Domain\Scale\Note;
use App\Domain\Scale\ScaleType;
use App\Service\Fretboard\FretboardMapper;
use App\Service\Scale\ScaleGenerator;
use App\Service\Scale\ScaleRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class FretboardMapperTest extends TestCase
{
    private FretboardMapper $mapper;

    private ScaleGenerator $scaleGenerator;

    protected function setUp(): void
    {
        $this->mapper = new FretboardMapper();
        $this->scaleGenerator = new ScaleGenerator(new ScaleRepository());
    }

    #[Test]
    public function fret_count_returns_twenty_two(): void
    {
        $this->assertSame(22, $this->mapper->fretCount());
    }

    #[Test]
    public function fret_markers_returns_expected_positions(): void
    {
        $markers = $this->mapper->fretMarkers();

        $this->assertSame([3, 5, 7, 9, 12, 15, 17, 19, 21], $markers);
    }

    #[Test]
    public function double_fret_markers_returns_twelfth_fret(): void
    {
        $markers = $this->mapper->doubleFretMarkers();

        $this->assertSame([12], $markers);
    }

    #[Test]
    public function maps_scale_to_fretboard_positions(): void
    {
        $rootNote = Note::fromName('C');
        $scale = $this->scaleGenerator->generate($rootNote, ScaleType::Major);
        $tuning = Tuning::standard();

        $positions = $this->mapper->mapScaleToFretboard($scale, $tuning);

        $this->assertNotEmpty($positions);
    }

    #[Test]
    public function all_positions_are_in_scale(): void
    {
        $rootNote = Note::fromName('C');
        $scale = $this->scaleGenerator->generate($rootNote, ScaleType::Major);
        $tuning = Tuning::standard();

        $positions = $this->mapper->mapScaleToFretboard($scale, $tuning);

        foreach ($positions as $position) {
            $this->assertTrue($position->isInScale());
            $this->assertTrue($scale->containsNote($position->note()));
        }
    }

    #[Test]
    public function root_notes_are_marked_correctly(): void
    {
        $rootNote = Note::fromName('C');
        $scale = $this->scaleGenerator->generate($rootNote, ScaleType::Major);
        $tuning = Tuning::standard();

        $positions = $this->mapper->mapScaleToFretboard($scale, $tuning);
        $rootPositions = array_filter($positions, fn (\App\Domain\Fretboard\FretboardPosition $p): bool => $p->isRoot());

        $this->assertNotEmpty($rootPositions);

        foreach ($rootPositions as $position) {
            $this->assertSame('C', $position->note()->name());
        }
    }

    #[Test]
    public function positions_span_all_strings(): void
    {
        $rootNote = Note::fromName('C');
        $scale = $this->scaleGenerator->generate($rootNote, ScaleType::Major);
        $tuning = Tuning::standard();

        $positions = $this->mapper->mapScaleToFretboard($scale, $tuning);
        $strings = array_unique(array_map(fn (\App\Domain\Fretboard\FretboardPosition $p): int => $p->stringNumber(), $positions));

        $this->assertCount(6, $strings);
    }

    #[Test]
    public function positions_include_open_strings(): void
    {
        $rootNote = Note::fromName('E');
        $scale = $this->scaleGenerator->generate($rootNote, ScaleType::Major);
        $tuning = Tuning::standard();

        $positions = $this->mapper->mapScaleToFretboard($scale, $tuning);
        $openPositions = array_filter($positions, fn (\App\Domain\Fretboard\FretboardPosition $p): bool => 0 === $p->fretNumber());

        $this->assertNotEmpty($openPositions);
    }
}
