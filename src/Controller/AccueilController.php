<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\Centimes;
use App\Domain\Depense;
use App\Domain\DepotDepenses;
use App\Domain\Soldes;
use App\Form\DepenseType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    /** @param list<string> $personnes */
    public function __construct(
        #[Autowire(param: 'app.personnes')]
        private readonly array $personnes,
        private readonly DepotDepenses $depot,
    ) {
    }

    #[Route('/', name: 'accueil', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $formulaire = $this->createForm(DepenseType::class);
        $formulaire->handleRequest($request);

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            /** @var array{payeur: string|null, montant: int, participants: list<string>} $saisie */
            $saisie = $formulaire->getData();

            try {
                $this->depot->ajouter(new Depense($saisie['payeur'] ?? '', $saisie['montant'], $saisie['participants']));

                return $this->redirectToRoute('accueil');
            } catch (\InvalidArgumentException $refus) {
                $formulaire->addError(new FormError($refus->getMessage()));
            }
        }

        $soldes = Soldes::calculer($this->personnes, $this->depot->toutes());

        return $this->render('accueil.html.twig', [
            'soldes' => array_map(Centimes::enTexte(...), $soldes),
            'formulaire' => $formulaire,
        ]);
    }
}
