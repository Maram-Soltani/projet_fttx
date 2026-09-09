<?php

namespace App\Controller;

use App\Entity\PrerequisProjet;
use App\Entity\Projet;
use App\Form\PrerequisProjetType;
use App\Service\PhaseAccessChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/projet/{id}/prerequis')]
#[IsGranted('ROLE_INGENIEUR')]
final class PrerequisProjetController extends AbstractController
{
    #[Route(name: 'app_prerequis_projet_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Projet $projet,
        EntityManagerInterface $entityManager,
        PhaseAccessChecker $phaseAccessChecker
    ): Response {
        $access = $phaseAccessChecker->check($projet, 'PREREQUIS');
        if (!$access['unlocked']) {
            $this->addFlash('error', $access['message']);

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()]);
        }

        $prerequis = $projet->getPrerequisProjet() ?? new PrerequisProjet();

        $form = $this->createForm(PrerequisProjetType::class, $prerequis);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$prerequis->getProjet()) {
                $projet->setPrerequisProjet($prerequis);
            }

            $entityManager->persist($prerequis);
            $entityManager->flush();

            $this->addFlash('success', 'Prérequis enregistrés.');

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('prerequis_projet/edit.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }
}
