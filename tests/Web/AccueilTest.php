<?php

declare(strict_types=1);

namespace App\Tests\Web;

use App\Controller\AccueilController;
use App\Domain\DepotDepenses;
use App\Form\DepenseType;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

final class AccueilTest extends WebTestCase
{
    /** Chaque test part d'une base vide. */
    protected function setUp(): void
    {
        $base = new \PDO('sqlite:'.dirname(__DIR__, 2).'/var/depenses_test'.(string) getenv('TEST_TOKEN').'.sqlite');
        $base->exec('DROP TABLE IF EXISTS depense');
    }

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

    public function testLesDepensesSontConserveesDUnNavigateurALAutre(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');
        $client->submitForm('Ajouter', [
            'depense[payeur]' => 'Alice',
            'depense[montant]' => '10,00',
            'depense[participants]' => ['Alice', 'Bob', 'Chloé'],
        ]);

        // Sans ses cookies, le client est un nouveau navigateur.
        $client->getCookieJar()->clear();
        $page = $client->request('GET', '/');

        self::assertSame(
            ['Alice : +6,66', 'Bob : -3,33', 'Chloé : -3,33'],
            $page->filter('#soldes li')->each(static fn (Crawler $ligne): string => $ligne->text()),
        );
    }

    public function testUneDepenseEnvoyeeSansPayeurAfficheUneErreur(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        // Le formulaire a toujours un payeur sélectionné : on fabrique donc la requête.
        $client->request('POST', '/', ['depense' => [
            'montant' => '10,00',
            'participants' => ['Alice', 'Bob'],
            '_token' => 'csrf-token',
        ]]);

        self::assertResponseIsUnprocessable();
        self::assertSelectorTextContains('form', 'Il faut un payeur.');
    }

    public function testUnNomContenantDuHtmlEstAfficheEchappe(): void
    {
        $client = self::createClient();
        $conteneur = self::getContainer();
        $personnes = ['<b>Zoé</b>', 'Bob'];

        // La liste vient de la configuration : on la remplace pour ce test seulement.
        $depot = $conteneur->get(DepotDepenses::class);
        self::assertInstanceOf(DepotDepenses::class, $depot);
        $controleur = new AccueilController($personnes, $depot);
        $controleur->setContainer($conteneur);
        $conteneur->set(AccueilController::class, $controleur);
        $conteneur->set(DepenseType::class, new DepenseType($personnes));

        $page = $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSame('<b>Zoé</b> : 0,00', $page->filter('#soldes li')->first()->text());
        self::assertSame('<b>Zoé</b>', $page->filter('option')->first()->text());
        self::assertSelectorNotExists('b');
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
