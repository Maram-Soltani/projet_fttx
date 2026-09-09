<?php

namespace App\Controller;

use App\Entity\Projet;
use App\Form\ProjetType;
use App\Repository\ProjetRepository;
use App\Service\PhaseAccessChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/projet')]
final class ProjetController extends AbstractController
{
    private const PHASE_ORDER = [
        'IDEE' => 1,
        'ETUDE' => 2,
        'VALIDATION' => 3,
        'PREREQUIS' => 4,
        'DEPLOIEMENT' => 5,
        'RECEPTION' => 6,
        'PRODUCTION' => 7,
    ];

    private const PHASE_LABELS = [
        'IDEE' => 'Idée',
        'ETUDE' => 'Étude',
        'VALIDATION' => 'Validation',
        'PREREQUIS' => 'Prérequis',
        'DEPLOIEMENT' => 'Déploiement',
        'RECEPTION' => 'Réception',
        'PRODUCTION' => 'Production',
    ];

    // Consultation : ouverte à l'Ingénieur ET au Chef de projet
    // (déjà garanti par security.yaml sur ^/projet).

    #[Route(name: 'app_projet_index', methods: ['GET'])]
    public function index(Request $request, ProjetRepository $projetRepository): Response
    {
        $q = $request->query->get('q');
        $statut = $request->query->get('statut');
        $localisation = $request->query->get('localisation');

        return $this->render('projet/index.html.twig', [
            'projets' => $projetRepository->search($q, $statut, $localisation),
            'q' => $q,
            'statut' => $statut,
            'localisation' => $localisation,
            'dashboard' => $this->buildDashboardData($projetRepository),
        ]);
    }

    // ------------------------------------------------------------------
    // Création : réservée à l'Ingénieur / Technicien (il "crée et gère
    // les projets"). IMPORTANT : cette route "/new" doit être déclarée
    // AVANT la route "/{id}" (show), sinon Symfony interprète "new"
    // comme une valeur d'id et cherche un Projet avec id="new".
    // ------------------------------------------------------------------

    #[Route('/new', name: 'app_projet_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_INGENIEUR')]
    public function new(Request $request, EntityManagerInterface $entityManager, ProjetRepository $projetRepository): Response
    {
        $projet = new Projet();
        $form = $this->createForm(ProjetType::class, $projet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $existant = $projetRepository->findOneBy(['reference' => $projet->getReference()]);
            if ($existant) {
                $form->get('reference')->addError(new FormError('Cette référence est déjà utilisée par un autre projet.'));

                return $this->render('projet/new.html.twig', [
                    'projet' => $projet,
                    'form' => $form,
                ]);
            }

            if (!$this->checkPhaseAutorisee($form, $projet)) {
                return $this->render('projet/new.html.twig', [
                    'projet' => $projet,
                    'form' => $form,
                ]);
            }

            $projet->setDateCreation(new \DateTimeImmutable());
            $projet->setCreatedBy($this->getUser());

            $entityManager->persist($projet);
            $entityManager->flush();

            $this->addFlash('success', 'Projet créé avec succès.');

            return $this->redirectToRoute('app_projet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('projet/new.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_projet_show', methods: ['GET'])]
    public function show(Projet $projet, PhaseAccessChecker $phaseAccessChecker): Response
    {
        return $this->render('projet/show.html.twig', [
            'projet' => $projet,
            'unlocked' => $phaseAccessChecker->unlockedMap($projet),
        ]);
    }

    // ------------------------------------------------------------------
    // Modification : ouverte à l'Ingénieur ET au Chef de projet
    // (pas d'IsGranted supplémentaire ici : ^/projet dans security.yaml
    // couvre déjà ces deux rôles).
    // ------------------------------------------------------------------

    #[Route('/{id}/edit', name: 'app_projet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Projet $projet, EntityManagerInterface $entityManager, ProjetRepository $projetRepository): Response
    {
        $form = $this->createForm(ProjetType::class, $projet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $existant = $projetRepository->findOneBy(['reference' => $projet->getReference()]);
            if ($existant && $existant->getId() !== $projet->getId()) {
                $form->get('reference')->addError(new FormError('Cette référence est déjà utilisée par un autre projet.'));

                return $this->render('projet/edit.html.twig', [
                    'projet' => $projet,
                    'form' => $form,
                ]);
            }

            if (!$this->checkPhaseAutorisee($form, $projet)) {
                return $this->render('projet/edit.html.twig', [
                    'projet' => $projet,
                    'form' => $form,
                ]);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Projet mis à jour.');

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('projet/edit.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }

    // ------------------------------------------------------------------
    // Suppression : réservée à l'Ingénieur / Technicien.
    // ------------------------------------------------------------------

    #[Route('/{id}', name: 'app_projet_delete', methods: ['POST'])]
    #[IsGranted('ROLE_INGENIEUR')]
    public function delete(Request $request, Projet $projet, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$projet->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($projet);
            $entityManager->flush();

            $this->addFlash('success', 'Projet supprimé.');
        }

        return $this->redirectToRoute('app_projet_index', [], Response::HTTP_SEE_OTHER);
    }

    private function checkPhaseAutorisee($form, Projet $projet): bool
    {
        $phaseDemandee = self::PHASE_ORDER[$projet->getPhaseActuelle()] ?? 1;

        if ($phaseDemandee < self::PHASE_ORDER['PREREQUIS']) {
            return true;
        }

        $validation = $projet->getValidationProjet();
        $estValide = $validation && 'VALIDE' === $validation->getStatut();

        if (!$estValide) {
            $form->get('phaseActuelle')->addError(new FormError(
                "Impossible de passer à cette phase : le projet doit d'abord être validé (phase 3 · Validation)."
            ));

            return false;
        }

        return true;
    }

    /**
     * Données pour le "Tableau de bord analytique" affiché sous la liste des projets.
     *
     * @return array{phases: array, regions: array, clients: array}
     */
    private function buildDashboardData(ProjetRepository $projetRepository): array
    {
        $counts = $projetRepository->countGroupedByPhase();
        $phases = [
            'labels' => array_values(self::PHASE_LABELS),
            'data' => array_map(
                fn (string $code) => $counts[$code] ?? 0,
                array_keys(self::PHASE_LABELS)
            ),
        ];

        $regionsSummary = $projetRepository->summaryByRegion(10);
        $regions = [
            'labels' => array_column($regionsSummary, 'nom'),
            'data' => array_map(fn (array $r) => (int) $r['total'], $regionsSummary),
        ];

        $clientsSummary = $projetRepository->sumClientsParResponsable();
        $clients = [
            'labels' => array_map(
                fn (array $row) => trim(($row['prenom'] ?? '').' '.($row['nom'] ?? '')),
                $clientsSummary
            ),
            'data' => array_map(fn (array $row) => (int) $row['nbClients'], $clientsSummary),
        ];

        return [
            'phases' => $phases,
            'regions' => $regions,
            'clients' => $clients,
        ];
    }
}
