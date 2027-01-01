<?php

declare(strict_types=1);

namespace App\Tests\Web;

use Facebook\WebDriver\WebDriverBy;
use Symfony\Component\Panther\PantherTestCase;

/** Tests lents, dans un vrai Chrome : seulement ce qui dépend de JavaScript. */
final class NavigateurTest extends PantherTestCase
{
    public static function setUpBeforeClass(): void
    {
        // Panther cherche « ./drivers », un chemin que Windows refuse d'exécuter.
        putenv('PATH='.dirname(__DIR__, 2).\DIRECTORY_SEPARATOR.'drivers'.\PATH_SEPARATOR.getenv('PATH'));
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
}
