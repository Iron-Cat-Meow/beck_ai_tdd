<?php

declare(strict_types=1);

namespace App\Tests\Web;

use PHPUnit\Framework\Attributes\TestWith;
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

    public function testLeFormulaireAjouteUneDepenseEtLesSoldesChangent(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        $client->submitForm('Ajouter', [
            'depense[payeur]' => 'Alice',
            'depense[montant]' => '10,00',
            'depense[participants]' => ['Alice', 'Bob', 'Chloé'],
        ]);
        self::assertResponseRedirects('/');

        $page = $client->followRedirect();
        self::assertSame(
            ['Alice : +6,66', 'Bob : -3,33', 'Chloé : -3,33'],
            $page->filter('#soldes li')->each(static fn (Crawler $ligne): string => $ligne->text()),
        );
    }

    /** @param list<string> $participants */
    #[TestWith(['abc', ['Alice', 'Bob'], 'Le montant doit ressembler à 10,50.'])]
    #[TestWith(['', ['Alice', 'Bob'], 'Le montant doit ressembler à 10,50.'])]
    #[TestWith(['0', ['Alice', 'Bob'], 'Le montant doit être supérieur à zéro.'])]
    #[TestWith(['10,00', [], 'Il faut au moins un participant.'])]
    public function testUneSaisieInvalideAfficheUneErreurEtNEnregistreRien(
        string $montant,
        array $participants,
        string $erreur,
    ): void {
        $client = self::createClient();
        $client->request('GET', '/');

        $client->submitForm('Ajouter', [
            'depense[payeur]' => 'Alice',
            'depense[montant]' => $montant,
            'depense[participants]' => $participants,
        ]);
        self::assertResponseIsUnprocessable();
        self::assertSelectorTextContains('form', $erreur);

        $page = $client->request('GET', '/');
        self::assertSame(
            ['Alice : 0,00', 'Bob : 0,00', 'Chloé : 0,00'],
            $page->filter('#soldes li')->each(static fn (Crawler $ligne): string => $ligne->text()),
        );
    }
}
