<?php

declare(strict_types=1);

namespace App\Domain;

interface DepotDepenses
{
    /** @return list<Depense> dans l'ordre de saisie */
    public function toutes(): array;

    public function ajouter(Depense $depense): void;
}
