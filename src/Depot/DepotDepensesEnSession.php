<?php

declare(strict_types=1);

namespace App\Depot;

use App\Domain\Depense;
use App\Domain\DepotDepenses;
use Symfony\Component\HttpFoundation\RequestStack;

/** Provisoire : chaque navigateur a ses propres dépenses, en attendant SQLite. */
final readonly class DepotDepensesEnSession implements DepotDepenses
{
    private const string CLE = 'depenses';

    public function __construct(private RequestStack $requetes)
    {
    }

    public function toutes(): array
    {
        /** @var list<Depense> $depenses seule cette classe écrit sous cette clé */
        $depenses = $this->requetes->getSession()->get(self::CLE, []);

        return $depenses;
    }

    public function ajouter(Depense $depense): void
    {
        $this->requetes->getSession()->set(self::CLE, [...$this->toutes(), $depense]);
    }
}
