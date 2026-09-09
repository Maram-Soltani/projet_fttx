<?php

namespace App\Controller;

use App\Repository\ProjetRepository;
use App\Repository\RegionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/backoffice/projets')]
#[IsGranted('ROLE_ADMIN')]
class AdminProjetController extends AbstractController
{
    #[Route(name: 'app_admin_projet_index', methods: ['GET'])]
    public function index(ProjetRepository $projetRepository, RegionRepository $regionRepository): Response
    {
        $phaseLabels = [
            'IDEE' => 'Idée',
            'ETUDE' => 'Étude',
            'VALIDATION' => 'Validation',
            'PREREQUIS' => 'Prérequis',
            'DEPLOIEMENT' => 'Déploiement',
            'RECEPTION' => 'Réception',
            'PRODUCTION' => 'Production',
        ];
        $counts = $projetRepository->countGroupedByPhase();
        $parPhase = [];
        foreach ($phaseLabels as $code => $label) {
            $parPhase[] = ['label' => $label, 'total' => $counts[$code] ?? 0];
        }

        $parRegion = $projetRepository->summaryByRegion(24);
        $clientsParResponsable = $projetRepository->sumClientsParResponsable();

        return $this->render('admin_projet/index.html.twig', [
            'total' => $projetRepository->countAll(),
            'totalRegions' => $regionRepository->countAll(),
            'parPhase' => $parPhase,
            'parRegion' => $parRegion,
            'clientsParResponsable' => $clientsParResponsable,
            'projets' => $projetRepository->findRecent(200),
            // Tableaux "à plat" prêts pour les graphiques Chart.js
            'chartPhaseLabels' => array_column($parPhase, 'label'),
            'chartPhaseData' => array_column($parPhase, 'total'),
            'chartRegionLabels' => array_column($parRegion, 'nom'),
            'chartRegionData' => array_column($parRegion, 'total'),
            'chartClientLabels' => array_map(fn (array $c) => $c['prenom'].' '.$c['nom'], $clientsParResponsable),
            'chartClientData' => array_column($clientsParResponsable, 'nbClients'),
        ]);
    }
}
