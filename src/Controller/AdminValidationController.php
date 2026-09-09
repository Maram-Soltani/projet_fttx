<?php

namespace App\Controller;

use App\Entity\Projet;
use App\Entity\ValidationProjet;
use App\Form\ValidationProjetType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/projet/{id}/validation')]
#[IsGranted('ROLE_CHEF_PROJET')]
final class AdminValidationController extends AbstractController
{
    #[Route(name: 'app_admin_validation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Projet $projet, EntityManagerInterface $entityManager): Response
    {
        $validation = $projet->getValidationProjet() ?? new ValidationProjet();

        $form = $this->createForm(ValidationProjetType::class, $validation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$validation->getProjet()) {
                $projet->setValidationProjet($validation);
            }

            $validation->setDateValidation(new \DateTimeImmutable());
            $validation->setValidateur($this->getUser());

            // Décision du chef de projet : fait avancer (ou bloque) le projet.
            if ('VALIDE' === $validation->getStatut()) {
                $projet->setPhaseActuelle('PREREQUIS');
            } else {
                $projet->setStatut('REJETE');
            }

            $entityManager->persist($validation);
            $entityManager->flush();

            $this->addFlash('success', 'Décision de validation enregistrée.');

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin_validation/edit.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }
}
