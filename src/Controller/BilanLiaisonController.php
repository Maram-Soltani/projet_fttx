<?php

namespace App\Controller;

use App\Entity\BilanLiaison;
use App\Entity\Projet;
use App\Form\BilanLiaisonType;
use App\Repository\BilanLiaisonRepository;
use App\Service\LinkBudgetCalculator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/bilan/liaison')]
final class BilanLiaisonController extends AbstractController
{
    #[Route(name: 'app_bilan_liaison_index', methods: ['GET'])]
    public function index(BilanLiaisonRepository $bilanLiaisonRepository): Response
    {
        return $this->render('bilan_liaison/index.html.twig', [
            'bilan_liaisons' => $bilanLiaisonRepository->findAll(),
        ]);
    }

    #[Route('/new/{projetId}', name: 'app_bilan_liaison_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        LinkBudgetCalculator $calculator,
        int $projetId
    ): Response {
        $projet = $entityManager->getRepository(Projet::class)->find($projetId);

        if (!$projet) {
            throw $this->createNotFoundException('Projet introuvable.');
        }

        $bilanLiaison = new BilanLiaison();
        $bilanLiaison->setProjet($projet);

        $form = $this->createForm(BilanLiaisonType::class, $bilanLiaison);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $resultats = $calculator->calculer([
                'puissanceEmise' => $bilanLiaison->getPuissanceEmise(),
                'sensibiliteRecepteur' => $bilanLiaison->getSensibiliteRecepteur(),
                'longueurKm' => $bilanLiaison->getLongueurLiaison(),
                'affaiblissementLineique' => $bilanLiaison->getAffaiblissementLineique(),
                'nombreConnecteurs' => $bilanLiaison->getNombreConnecteurs(),
                'nombreEpissures' => $bilanLiaison->getNombreEpissures(),
                'margeSecurite' => $bilanLiaison->getMargeSecurite() ?? 0,
            ]);

            $bilanLiaison->setAttenuationTotale($resultats['attenuationTotale']);
            $bilanLiaison->setPuissanceRecue($resultats['puissanceRecue']);
            $bilanLiaison->setMargeDisponible($resultats['margeDisponible']);
            $bilanLiaison->setDistanceMaxTheorique($resultats['distanceMaxTheorique']);
            $bilanLiaison->setDateCalcul(new \DateTimeImmutable());

            $entityManager->persist($bilanLiaison);
            $entityManager->flush();

            return $this->redirectToRoute('app_projet_show', ['id' => $projetId], Response::HTTP_SEE_OTHER);
        }

        return $this->render('bilan_liaison/new.html.twig', [
            'bilan_liaison' => $bilanLiaison,
            'projet' => $projet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_bilan_liaison_show', methods: ['GET'])]
    public function show(BilanLiaison $bilanLiaison): Response
    {
        return $this->render('bilan_liaison/show.html.twig', [
            'bilan_liaison' => $bilanLiaison,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_bilan_liaison_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, BilanLiaison $bilanLiaison, EntityManagerInterface $entityManager, LinkBudgetCalculator $calculator): Response
    {
        $form = $this->createForm(BilanLiaisonType::class, $bilanLiaison);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // On recalcule les résultats si les paramètres ont changé
            $resultats = $calculator->calculer([
                'puissanceEmise' => $bilanLiaison->getPuissanceEmise(),
                'sensibiliteRecepteur' => $bilanLiaison->getSensibiliteRecepteur(),
                'longueurKm' => $bilanLiaison->getLongueurLiaison(),
                'affaiblissementLineique' => $bilanLiaison->getAffaiblissementLineique(),
                'nombreConnecteurs' => $bilanLiaison->getNombreConnecteurs(),
                'nombreEpissures' => $bilanLiaison->getNombreEpissures(),
                'margeSecurite' => $bilanLiaison->getMargeSecurite() ?? 0,
            ]);

            $bilanLiaison->setAttenuationTotale($resultats['attenuationTotale']);
            $bilanLiaison->setPuissanceRecue($resultats['puissanceRecue']);
            $bilanLiaison->setMargeDisponible($resultats['margeDisponible']);
            $bilanLiaison->setDistanceMaxTheorique($resultats['distanceMaxTheorique']);

            $entityManager->flush();

            return $this->redirectToRoute('app_projet_show', ['id' => $bilanLiaison->getProjet()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('bilan_liaison/edit.html.twig', [
            'bilan_liaison' => $bilanLiaison,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_bilan_liaison_delete', methods: ['POST'])]
    public function delete(Request $request, BilanLiaison $bilanLiaison, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$bilanLiaison->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($bilanLiaison);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_bilan_liaison_index', [], Response::HTTP_SEE_OTHER);
    }
}
