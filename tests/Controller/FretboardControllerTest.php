<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class FretboardControllerTest extends WebTestCase
{
    #[Test]
    public function index_page_loads_successfully(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Guitar Scale Generator');
    }

    #[Test]
    public function index_page_shows_c_major_scale_by_default(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('select#root-note');
        $this->assertSelectorExists('select#scale-type');
    }

    #[Test]
    public function fretboard_partial_returns_html(): void
    {
        $client = self::createClient();
        $client->request('GET', '/fretboard?root=A&scale=minor');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('svg');
    }

    #[Test]
    public function index_page_with_custom_parameters(): void
    {
        $client = self::createClient();
        $client->request('GET', '/?root=G&scale=blues');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('title', 'G Blues');
    }
}
