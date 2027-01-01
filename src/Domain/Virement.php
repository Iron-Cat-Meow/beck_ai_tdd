<?php

declare(strict_types=1);

namespace App\Domain;

final readonly class Virement
{
    /** @param int $montant en centimes */
    public function __construct(
        public string $de,
        public string $vers,
        public int $montant,
    ) {
    }
}
