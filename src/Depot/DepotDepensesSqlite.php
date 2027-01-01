<?php

declare(strict_types=1);

namespace App\Depot;

use App\Domain\Depense;
use App\Domain\DepotDepenses;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final readonly class DepotDepensesSqlite implements DepotDepenses
{
    private \PDO $base;

    public function __construct(#[Autowire(param: 'app.base')] string $fichier)
    {
        $this->base = new \PDO('sqlite:'.$fichier);
        // Les participants sont une liste JSON : leur ordre décide qui reçoit les centimes restants.
        $this->base->exec(
            'CREATE TABLE IF NOT EXISTS depense (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                payeur TEXT NOT NULL,
                montant INTEGER NOT NULL,
                participants TEXT NOT NULL
            )',
        );
    }

    public function toutes(): array
    {
        $requete = $this->base->prepare('SELECT payeur, montant, participants FROM depense ORDER BY id');
        $requete->execute();

        $depenses = [];
        /** @var array{payeur: string, montant: int, participants: string} $ligne */
        foreach ($requete->fetchAll(\PDO::FETCH_ASSOC) as $ligne) {
            /** @var list<string> $participants */
            $participants = json_decode($ligne['participants'], true, flags: \JSON_THROW_ON_ERROR);
            $depenses[] = new Depense($ligne['payeur'], $ligne['montant'], $participants);
        }

        return $depenses;
    }

    public function ajouter(Depense $depense): void
    {
        $this->base
            ->prepare('INSERT INTO depense (payeur, montant, participants) VALUES (?, ?, ?)')
            ->execute([
                $depense->payeur,
                $depense->montant,
                json_encode($depense->participants, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE),
            ]);
    }
}
