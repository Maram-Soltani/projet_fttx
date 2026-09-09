<?php

namespace App\Controller;

use App\Entity\EtudeProjet;
use App\Entity\Projet;
use App\Form\EtudeProjetType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/projet/{id}/etude')]
#[IsGranted('ROLE_INGENIEUR')]
final class EtudeProjetController extends AbstractController
{
    #[Route(name: 'app_etude_projet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Projet $projet, EntityManagerInterface $entityManager): Response
    {
        // Un seul formulaire qui sert à la fois à créer (1ère saisie) et à
        // modifier l'étude d'un projet, puisque la relation est en 1-1.
        $etude = $projet->getEtudeProjet() ?? new EtudeProjet();

        $form = $this->createForm(EtudeProjetType::class, $etude);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$etude->getProjet()) {
                $projet->setEtudeProjet($etude);
            }

            $entityManager->persist($etude);
            $entityManager->flush();

            $this->addFlash('success', 'Étude enregistrée.');

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('etude_projet/edit.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }
}
