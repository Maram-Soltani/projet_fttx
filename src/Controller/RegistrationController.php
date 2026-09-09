<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\RegistrationType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/inscription', name: 'app_register')]
    public function register(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        UtilisateurRepository $utilisateurRepository
    ): Response {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        $utilisateur = new Utilisateur();
        $form = $this->createForm(RegistrationType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Contrôle : l'email ne doit pas déjà être utilisé par un
            // autre compte.
            $existant = $utilisateurRepository->findOneBy(['email' => $utilisateur->getEmail()]);
            if ($existant) {
                $form->get('email')->addError(new FormError('Un compte existe déjà avec cet email.'));
            } else {
                $hashedPassword = $passwordHasher->hashPassword(
                    $utilisateur,
                    $form->get('plainPassword')->getData()
                );
                $utilisateur->setPassword($hashedPassword);

                $entityManager->persist($utilisateur);
                $entityManager->flush();

                $this->addFlash('success', 'Compte créé avec succès. Vous pouvez maintenant vous connecter.');

                return $this->redirectToRoute('app_login');
            }
        }

        return $this->render('security/register.html.twig', [
            'form' => $form,
        ]);
    }
}
