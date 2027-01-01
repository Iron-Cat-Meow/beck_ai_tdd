<?php

declare(strict_types=1);

namespace App\Tests\Web;

use Facebook\WebDriver\WebDriverBy;
use Symfony\Component\Panther\Client;
use Symfony\Component\Panther\PantherTestCase;

/** Tests lents, dans un vrai Chrome : seulement ce qui dépend de JavaScript. */
final class NavigateurTest extends PantherTestCase
{
    public static function setUpBeforeClass(): void
    {
        // Panther cherche « ./drivers », un chemin que Windows refuse d'exécuter.
        putenv('PATH='.dirname(__DIR__, 2).\DIRECTORY_SEPARATOR.'drivers'.\PATH_SEPARATOR.getenv('PATH'));
    }

    /** Chaque test part d'une base vide. */
    protected function setUp(): void
    {
        $base = new \PDO('sqlite:'.dirname(__DIR__, 2).'/var/depenses_test'.(string) getenv('TEST_TOKEN').'.sqlite');
        $base->exec('DROP TABLE IF EXISTS depense');
    }

    public function testLApercuSeMetAJourPendantLaSaisie(): void
    {
        $client = self::createPantherClient();
        $client->request('GET', '/');
        $montant = $client->findElement(WebDriverBy::name('depense[montant]'));

        $montant->sendKeys('10,00');
        $client->findElement(WebDriverBy::cssSelector('input[value="Alice"]'))->click();
        $client->findElement(WebDriverBy::cssSelector('input[value="Bob"]'))->click();
        $client->waitForElementToContain('output', '5,00 par personne', 5);

        $client->findElement(WebDriverBy::cssSelector('input[value="Chloé"]'))->click();
        $client->waitForElementToContain('output', '3,33 ou 3,34 par personne', 5);

        $montant->sendKeys('abc');
        $client->waitForElementToNotContain('output', 'par personne', 5);

        self::assertSelectorTextSame('output', '');
    }

    public function testUnParcoursCompletPasseDansUnVraiNavigateur(): void
    {
        $client = self::createPantherClient();
        $client->request('GET', '/');
        self::assertSame(['Alice : 0,00', 'Bob : 0,00', 'Chloé : 0,00'], self::soldes($client));

        self::remplir($client, 'Bob', '10,00');
        $client->waitForElementToContain('output', '3,33 ou 3,34 par personne', 5);
        $client->findElement(WebDriverBy::cssSelector('form button'))->click();
        $client->waitForElementToContain('#soldes', '+6,67', 5);
        $attendus = ['Alice : -3,34', 'Bob : +6,67', 'Chloé : -3,33'];
        self::assertSame($attendus, self::soldes($client));

        self::remplir($client, 'Alice', '0');
        $client->findElement(WebDriverBy::cssSelector('form button'))->click();
        $client->waitForElementToContain('form', 'Le montant doit être supérieur à zéro.', 5);
        self::assertSame($attendus, self::soldes($client));

        $client->request('GET', '/');
        self::assertSame($attendus, self::soldes($client));
    }

    private static function remplir(Client $client, string $payeur, string $montant): void
    {
        $client->findElement(WebDriverBy::cssSelector('option[value="'.$payeur.'"]'))->click();
        $client->findElement(WebDriverBy::name('depense[montant]'))->sendKeys($montant);
        foreach (['Alice', 'Bob', 'Chloé'] as $participant) {
            $client->findElement(WebDriverBy::cssSelector('input[value="'.$participant.'"]'))->click();
        }
    }

    /** @phpstan-impure la page change entre deux lectures */
    private static function soldes(Client $client): mixed
    {
        return $client->executeScript(
            'return Array.from(document.querySelectorAll("#soldes li"), ligne => ligne.textContent.trim())',
        );
    }
}
