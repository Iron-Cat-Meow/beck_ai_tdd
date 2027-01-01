<?php

declare(strict_types=1);

namespace App\Tests\Domain;

use App\Domain\Depense;
use App\Domain\Soldes;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Règles vraies pour n'importe quelles dépenses, vérifiées sur des tirages aléatoires.
 * En cas d'échec, le message donne la graine : définir la variable d'environnement
 * GRAINE à cette valeur rejoue le même tirage en premier.
 */
final class SoldesProprietesTest extends TestCase
{
    private const int TIRAGES = 300;
    private const array PERSONNES = ['Alice', 'Bob', 'Chloé', 'David', 'Emma'];

    public function testLaSommeDesSoldesVautToujoursZero(): void
    {
        foreach (self::graines() as $graine) {
            $soldes = Soldes::calculer(self::PERSONNES, self::depenses($graine));

            self::assertSame(0, array_sum($soldes), 'GRAINE='.$graine);
        }
    }

    public function testLesPartsDUneDepenseTotalisentSonMontant(): void
    {
        foreach (self::graines() as $graine) {
            foreach (self::depenses($graine) as $depense) {
                self::assertSame($depense->montant, array_sum($depense->parts()), 'GRAINE='.$graine);
            }
        }
    }

    public function testDeuxPartsDUneDepenseDifferentDUnCentimeAuPlus(): void
    {
        foreach (self::graines() as $graine) {
            foreach (self::depenses($graine) as $depense) {
                foreach ($depense->parts() as $part) {
                    foreach ($depense->parts() as $autrePart) {
                        self::assertLessThanOrEqual(1, $part - $autrePart, 'GRAINE='.$graine);
                    }
                }
            }
        }
    }

    public function testLOrdreDeSaisieNeChangePasLesSoldes(): void
    {
        foreach (self::graines() as $graine) {
            $depenses = self::depenses($graine);
            $melangees = (new Randomizer(new Mt19937($graine)))->shuffleArray($depenses);

            self::assertSame(
                Soldes::calculer(self::PERSONNES, $depenses),
                Soldes::calculer(self::PERSONNES, $melangees),
                'GRAINE='.$graine,
            );
        }
    }

    /** @return list<int> */
    private static function graines(): array
    {
        $choisie = getenv('GRAINE');
        $premiere = is_string($choisie) && '' !== $choisie ? (int) $choisie : random_int(1, 1_000_000_000);

        return range($premiere, $premiere + self::TIRAGES - 1);
    }

    /** @return list<Depense> */
    private static function depenses(int $graine): array
    {
        $hasard = new Randomizer(new Mt19937($graine));
        $depenses = [];

        for ($restantes = $hasard->getInt(1, 10); $restantes > 0; --$restantes) {
            // Un tiers de très petits montants : c'est là que les centimes restants comptent le plus.
            $maximum = [5, 1_000, 100_000][$hasard->getInt(0, 2)];
            $personnes = $hasard->shuffleArray(self::PERSONNES);

            $depenses[] = new Depense(
                self::PERSONNES[$hasard->getInt(0, count(self::PERSONNES) - 1)],
                $hasard->getInt(1, $maximum),
                array_slice($personnes, 0, $hasard->getInt(1, count($personnes))),
            );
        }

        return $depenses;
    }
}
