<?php

namespace App\Controller;

use App\Repository\ProjetRepository;
use App\Repository\RegionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class HomeController extends AbstractController
{
    // Page publique, visible avant connexion. Redirige selon le rôle si déjà connecté.
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        if ($this->getUser()) {
            if ($this->isGranted('ROLE_ADMIN')) {
                return $this->redirectToRoute('app_dashboard');
            }

            // Ingénieur ou Chef de projet : leur espace de travail est la
            // liste des projets (CRUD + bilan), pas le tableau de bord.
            return $this->redirectToRoute('app_projet_index');
        }

        return $this->render('home/accueil.html.twig');
    }

    // Tableau de bord : réservé exclusivement à l'admin. Données réelles.
    #[Route('/tableau-de-bord', name: 'app_dashboard')]
    #[IsGranted('ROLE_ADMIN')]
    public function dashboard(ProjetRepository $projetRepository, RegionRepository $regionRepository): Response
    {
        $stats = [
            'regions' => $regionRepository->countAll(),
            'projets_actifs' => $projetRepository->countByStatuts(['EN_COURS']),
            'en_production' => $projetRepository->countByPhase('PRODUCTION'),
            'bloques' => $projetRepository->countByStatuts(['SUSPENDU', 'REJETE']),
        ];

        $phaseLabels = [
            'IDEE' => ['numero' => 1, 'nom' => 'Idée'],
            'ETUDE' => ['numero' => 2, 'nom' => 'Étude'],
            'VALIDATION' => ['numero' => 3, 'nom' => 'Validation'],
            'PREREQUIS' => ['numero' => 4, 'nom' => 'Prérequis'],
            'DEPLOIEMENT' => ['numero' => 5, 'nom' => 'Déploiement'],
            'RECEPTION' => ['numero' => 6, 'nom' => 'Réception'],
            'PRODUCTION' => ['numero' => 7, 'nom' => 'Production'],
        ];
        $counts = $projetRepository->countGroupedByPhase();
        $phases = [];
        foreach ($phaseLabels as $code => $info) {
            $phases[] = [
                'numero' => $info['numero'],
                'nom' => $info['nom'],
                'nombre' => $counts[$code] ?? 0,
            ];
        }

        $regions = [];
        foreach ($projetRepository->summaryByRegion(4) as $r) {
            if ($r['bloques'] > 0) {
                $statut = $r['bloques'].' bloqué'.($r['bloques'] > 1 ? 's' : '');
                $type = 'danger';
            } elseif ($r['production'] > 0) {
                $statut = $r['production'].' en production';
                $type = 'success';
            } elseif ($r['validation'] > 0) {
                $statut = $r['validation'].' en validation';
                $type = 'warning';
            } else {
                $statut = 'En cours';
                $type = 'neutral';
            }

            $regions[] = [
                'nom' => $r['nom'],
                'projets' => $r['total'],
                'statut' => $statut,
                'type' => $type,
            ];
        }

        $activites = [];
        foreach ($projetRepository->findRecent(5) as $projet) {
            $activites[] = [
                'texte' => 'Nouveau projet créé : '.$projet->getNom().($projet->getRegion() ? ' · '.$projet->getRegion()->getNom() : ''),
                'quand' => $this->relativeTime($projet->getDateCreation()),
            ];
        }

        return $this->render('home/index.html.twig', [
            'stats' => $stats,
            'phases' => $phases,
            'regions' => $regions,
            'activites' => $activites,
            'clientsParResponsable' => $projetRepository->sumClientsParResponsable(),
        ]);
    }

    private function relativeTime(?\DateTimeInterface $date): string
    {
        if (!$date) {
            return '';
        }

        $diff = (new \DateTime())->diff($date);

        if ($diff->days > 1) {
            return $diff->days.' jours';
        }
        if ($diff->days === 1) {
            return 'hier';
        }
        if ($diff->h > 0) {
            return 'il y a '.$diff->h.'h';
        }

        return 'il y a '.max($diff->i, 1).'min';
    }
}
