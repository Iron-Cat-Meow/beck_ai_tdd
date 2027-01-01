<?php

declare(strict_types=1);

namespace App\Tests\Domain;

use App\Domain\Remboursements;
use App\Domain\Virement;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RemboursementsTest extends TestCase
{
    /**
     * @param array<string, int> $soldes
     * @param list<Virement>     $virements
     */
    #[DataProvider('exemples')]
    public function testLesVirementsProposesRamenentLesSoldesAZero(array $soldes, array $virements): void
    {
        self::assertEquals($virements, Remboursements::proposer($soldes));
    }

    /** @return iterable<string, array{array<string, int>, list<Virement>}> */
    public static function exemples(): iterable
    {
        yield 'personne dans le groupe' => [[], []];
        yield 'tout le monde est à zéro' => [['Alice' => 0, 'Bob' => 0], []];
        yield 'deux personnes remboursent la même' => [
            ['Alice' => 1000, 'Bob' => -600, 'Chloé' => -400],
            [new Virement('Bob', 'Alice', 600), new Virement('Chloé', 'Alice', 400)],
        ];
        yield 'une personne en rembourse deux, le plus gros créancier d\'abord' => [
            ['Alice' => 300, 'Bob' => 700, 'Chloé' => -1000],
            [new Virement('Chloé', 'Bob', 700), new Virement('Chloé', 'Alice', 300)],
        ];
        yield 'le plus gros débiteur paie d\'abord' => [
            ['Alice' => -100, 'Bob' => -900, 'Chloé' => 1000],
            [new Virement('Bob', 'Chloé', 900), new Virement('Alice', 'Chloé', 100)],
        ];
        yield 'à montant égal, l\'ordre de la liste décide' => [
            ['Alice' => 500, 'Bob' => 500, 'Chloé' => -500, 'David' => -500],
            [new Virement('Chloé', 'Alice', 500), new Virement('David', 'Bob', 500)],
        ];
    }
}
