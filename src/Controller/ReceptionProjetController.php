<?php

namespace App\Controller;

use App\Entity\Projet;
use App\Entity\ReceptionProjet;
use App\Form\ReceptionProjetType;
use App\Service\PhaseAccessChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/projet/{id}/reception')]
#[IsGranted('ROLE_INGENIEUR')]
final class ReceptionProjetController extends AbstractController
{
    #[Route(name: 'app_reception_projet_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Projet $projet,
        EntityManagerInterface $entityManager,
        PhaseAccessChecker $phaseAccessChecker
    ): Response {
        $access = $phaseAccessChecker->check($projet, 'RECEPTION');
        if (!$access['unlocked']) {
            $this->addFlash('error', $access['message']);

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()]);
        }

        $reception = $projet->getReceptionProjet() ?? new ReceptionProjet();

        $form = $this->createForm(ReceptionProjetType::class, $reception);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$reception->getProjet()) {
                $projet->setReceptionProjet($reception);
            }

            $entityManager->persist($reception);
            $entityManager->flush();

            $this->addFlash('success', 'Réception enregistrée.');

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reception_projet/edit.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }
}
