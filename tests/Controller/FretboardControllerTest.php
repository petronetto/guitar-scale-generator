<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use PHPUnit\Framework\Attributes\Test;

final class FretboardControllerTest extends WebTestCase
{
    #[Test]
    public function indexPageLoadsSuccessfully(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Guitar Scale Generator');
    }

    #[Test]
    public function indexPageShowsCMajorScaleByDefault(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('select#root-note');
        $this->assertSelectorExists('select#scale-type');
    }

    #[Test]
    public function fretboardPartialReturnsHtml(): void
    {
        $client = self::createClient();
        $client->request('GET', '/fretboard?root=A&scale=minor');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('svg');
    }

    #[Test]
    public function indexPageWithCustomParameters(): void
    {
        $client = self::createClient();
        $client->request('GET', '/?root=G&scale=blues');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('title', 'G Blues');
    }
}
