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
use Symfony\Component\Form\FormInterface;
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
            try {
                $this->depot->ajouter($this->depenseSaisie($formulaire));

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

    /** Répond par la part de chacun, ou par un texte vide tant que la saisie est incomplète. */
    #[Route('/apercu', name: 'apercu', methods: ['POST'])]
    public function apercu(Request $request): Response
    {
        $formulaire = $this->createForm(DepenseType::class);
        $formulaire->handleRequest($request);
        $apercu = '';

        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            try {
                $parts = array_unique($this->depenseSaisie($formulaire)->parts());
                sort($parts);
                $apercu = implode(' ou ', array_map(Centimes::enTexteSansSigne(...), $parts)).' par personne';
            } catch (\InvalidArgumentException) {
                // Pendant la saisie, une dépense encore invalide n'est pas une erreur à signaler.
            }
        }

        return new Response($apercu, headers: ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function depenseSaisie(FormInterface $formulaire): Depense
    {
        /** @var array{payeur: string|null, montant: int, participants: list<string>} $saisie */
        $saisie = $formulaire->getData();

        return new Depense($saisie['payeur'] ?? '', $saisie['montant'], $saisie['participants']);
    }
}
