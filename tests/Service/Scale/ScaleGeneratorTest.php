<?php

declare(strict_types=1);

namespace App\Tests\Service\Scale;

use App\Domain\Scale\Note;
use App\Domain\Scale\ScaleType;
use App\Service\Scale\ScaleGenerator;
use App\Service\Scale\ScaleRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ScaleGeneratorTest extends TestCase
{
    private ScaleGenerator $generator;

    protected function setUp(): void
    {
        $this->generator = new ScaleGenerator(new ScaleRepository());
    }

    #[Test]
    public function generates_c_major_scale(): void
    {
        $rootNote = Note::fromName('C');
        $scale = $this->generator->generate($rootNote, ScaleType::Major);

        $noteNames = array_map(
            static fn (Note $n): string => $n->name(),
            $scale->notes(),
        );

        $this->assertSame(['C', 'D', 'E', 'F', 'G', 'A', 'B'], $noteNames);
    }

    #[Test]
    public function generates_a_minor_scale(): void
    {
        $rootNote = Note::fromName('A');
        $scale = $this->generator->generate($rootNote, ScaleType::Minor);

        $noteNames = array_map(
            static fn (Note $n): string => $n->name(),
            $scale->notes(),
        );

        $this->assertSame(['A', 'B', 'C', 'D', 'E', 'F', 'G'], $noteNames);
    }

    #[Test]
    public function generates_c_minor_pentatonic_scale(): void
    {
        $rootNote = Note::fromName('C');
        $scale = $this->generator->generate($rootNote, ScaleType::MinorPentatonic);

        $noteNames = array_map(
            static fn (Note $n): string => $n->name(),
            $scale->notes(),
        );

        $this->assertSame(['C', 'D#', 'F', 'G', 'A#'], $noteNames);
    }

    #[Test]
    public function generates_g_blues_scale(): void
    {
        $rootNote = Note::fromName('G');
        $scale = $this->generator->generate($rootNote, ScaleType::Blues);

        $noteNames = array_map(
            static fn (Note $n): string => $n->name(),
            $scale->notes(),
        );

        $this->assertSame(['G', 'A#', 'C', 'C#', 'D', 'F'], $noteNames);
    }

    #[Test]
    public function scale_contains_root_note(): void
    {
        $rootNote = Note::fromName('E');
        $scale = $this->generator->generate($rootNote, ScaleType::Major);

        $this->assertTrue($scale->containsNote($rootNote));
        $this->assertTrue($scale->isRootNote($rootNote));
    }

    #[Test]
    public function scale_does_not_contain_non_scale_note(): void
    {
        $rootNote = Note::fromName('C');
        $scale = $this->generator->generate($rootNote, ScaleType::Major);

        $nonScaleNote = Note::fromName('C#');

        $this->assertFalse($scale->containsNote($nonScaleNote));
    }
}
