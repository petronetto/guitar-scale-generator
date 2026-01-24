<?php

declare(strict_types=1);
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfonycasts\TailwindBundle\SymfonycastsTailwindBundle;

return [
    FrameworkBundle::class => ['all' => true],
    TwigBundle::class => ['all' => true],
    SymfonycastsTailwindBundle::class => ['all' => true],
];
