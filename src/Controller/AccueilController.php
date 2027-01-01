<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\Soldes;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    /** @param list<string> $personnes */
    public function __construct(
        #[Autowire(param: 'app.personnes')]
        private readonly array $personnes,
    ) {
    }

    #[Route('/', name: 'accueil', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('accueil.html.twig', [
            'soldes' => Soldes::calculer($this->personnes, []),
        ]);
    }
}
