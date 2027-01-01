<?php

declare(strict_types=1);

namespace App\Tests\Web;

use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ApercuTest extends WebTestCase
{
    /** @param list<string> $participants */
    #[TestWith(['10,00', ['Alice', 'Bob'], '5,00 par personne'])]
    #[TestWith(['10,00', ['Alice', 'Bob', 'Chloé'], '3,33 ou 3,34 par personne'])]
    #[TestWith(['abc', ['Alice', 'Bob'], ''])]
    #[TestWith(['0', ['Alice', 'Bob'], ''])]
    #[TestWith(['10,00', [], ''])]
    public function testLApercuDonneLaPartDeChacunOuRien(string $montant, array $participants, string $apercu): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        $client->request('POST', '/apercu', ['depense' => [
            'payeur' => 'Alice',
            'montant' => $montant,
            'participants' => $participants,
            '_token' => 'csrf-token',
        ]]);

        self::assertResponseIsSuccessful();
        self::assertSame($apercu, $client->getResponse()->getContent());
    }
}
