<?php

namespace App\Controller;

use App\Entity\DeploiementProjet;
use App\Entity\Projet;
use App\Form\DeploiementProjetType;
use App\Service\PhaseAccessChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/projet/{id}/deploiement')]
#[IsGranted('ROLE_INGENIEUR')]
final class DeploiementProjetController extends AbstractController
{
    #[Route(name: 'app_deploiement_projet_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Projet $projet,
        EntityManagerInterface $entityManager,
        PhaseAccessChecker $phaseAccessChecker
    ): Response {
        $access = $phaseAccessChecker->check($projet, 'DEPLOIEMENT');
        if (!$access['unlocked']) {
            $this->addFlash('error', $access['message']);

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()]);
        }

        $deploiement = $projet->getDeploiementProjet() ?? new DeploiementProjet();

        $form = $this->createForm(DeploiementProjetType::class, $deploiement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$deploiement->getProjet()) {
                $projet->setDeploiementProjet($deploiement);
            }

            $entityManager->persist($deploiement);
            $entityManager->flush();

            $this->addFlash('success', 'Déploiement enregistré.');

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('deploiement_projet/edit.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }
}
