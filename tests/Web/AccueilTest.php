<?php

declare(strict_types=1);

namespace App\Tests\Web;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

final class AccueilTest extends WebTestCase
{
    public function testLaPageDAccueilAfficheLeSoldeDeChaquePersonne(): void
    {
        $page = self::createClient()->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSame(
            ['Alice : 0,00', 'Bob : 0,00', 'Chloé : 0,00'],
            $page->filter('#soldes li')->each(static fn (Crawler $ligne): string => $ligne->text()),
        );
    }
}
