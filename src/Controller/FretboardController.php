<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\Fretboard\Tuning;
use App\Domain\Scale\Note;
use App\Domain\Scale\ScaleType;
use App\Service\Fretboard\FretboardMapper;
use App\Service\Scale\ScaleGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FretboardController extends AbstractController
{
    public function __construct(
        private readonly ScaleGenerator $scaleGenerator,
        private readonly FretboardMapper $fretboardMapper,
    ) {
    }

    #[Route('/', name: 'fretboard_index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $rootNoteName = $request->query->getString('root', 'C');
        $scaleTypeName = $request->query->getString('scale', 'major');

        $viewData = $this->buildViewData($rootNoteName, $scaleTypeName);

        return $this->render('fretboard/index.html.twig', $viewData);
    }

    #[Route('/fretboard', name: 'fretboard_partial', methods: ['GET'])]
    public function fretboardPartial(Request $request): Response
    {
        $rootNoteName = $request->query->getString('root', 'C');
        $scaleTypeName = $request->query->getString('scale', 'major');

        $viewData = $this->buildViewData($rootNoteName, $scaleTypeName);

        $response = $this->render('fretboard/_fretboard.html.twig', $viewData);
        $response->setSharedMaxAge(3600);
        $response->setMaxAge(3600);

        return $response;
    }

    /** @return array<string, mixed> */
    private function buildViewData(string $rootNoteName, string $scaleTypeName): array
    {
        $rootNote = Note::fromName($rootNoteName);
        $scaleType = ScaleType::tryFrom($scaleTypeName) ?? ScaleType::Major;
        $tuning = Tuning::standard();

        $scale = $this->scaleGenerator->generate($rootNote, $scaleType);
        $positions = $this->fretboardMapper->mapScaleToFretboard($scale, $tuning);

        $stringNames = [];
        for ($i = 1; $i <= $tuning->stringCount(); $i++) {
            $stringNames[] = $tuning->noteAtString($i)->name();
        }

        return [
            'rootNote' => $rootNote->name(),
            'scaleType' => $scaleType->value,
            'scaleDisplayName' => $scaleType->displayName(),
            'positions' => $positions,
            'allNotes' => Note::allNoteNames(),
            'allScales' => ScaleType::cases(),
            'fretCount' => $this->fretboardMapper->fretCount(),
            'fretMarkers' => $this->fretboardMapper->fretMarkers(),
            'doubleFretMarkers' => $this->fretboardMapper->doubleFretMarkers(),
            'stringCount' => $tuning->stringCount(),
            'stringNames' => $stringNames,
            'scaleNotes' => array_map(
                static fn (Note $n): string => $n->name(),
                $scale->notes(),
            ),
        ];
    }
}
