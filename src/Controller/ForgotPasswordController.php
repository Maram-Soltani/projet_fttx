<?php

namespace App\Controller;

use App\Form\ForgotPasswordType;
use App\Form\ResetPasswordType;
use App\Form\VerifyCodeType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class ForgotPasswordController extends AbstractController
{
    // ------------------------------------------------------------------
    // Étape 1 : l'utilisateur saisit son email, on lui envoie un code
    // à 6 chiffres par email.
    // ------------------------------------------------------------------
    #[Route('/mot-de-passe-oublie', name: 'app_forgot_password', methods: ['GET', 'POST'])]
    public function request(
        Request $request,
        UtilisateurRepository $utilisateurRepository,
        EntityManagerInterface $entityManager,
        MailerInterface $mailer
    ): Response {
        $form = $this->createForm(ForgotPasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->get('email')->getData();
            $utilisateur = $utilisateurRepository->findOneBy(['email' => $email]);

            // On garde l'email en session pour les étapes suivantes, que
            // le compte existe ou non (on ne révèle jamais s'il existe).
            $request->getSession()->set('reset_email', $email);
            $request->getSession()->remove('reset_verified');

            if ($utilisateur) {
                $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $utilisateur->setResetToken($code);
                $utilisateur->setResetTokenExpiresAt(new \DateTimeImmutable('+10 minutes'));
                $entityManager->flush();

                $mail = (new Email())
                    ->from('no-reply@fttx-manager.local')
                    ->to($utilisateur->getEmail())
                    ->subject('Votre code de réinitialisation — FTTX Manager')
                    ->html($this->renderView('emails/reset_password.html.twig', [
                        'utilisateur' => $utilisateur,
                        'code' => $code,
                    ]));

                $mailer->send($mail);
            }

            $this->addFlash('success', 'Si un compte existe avec cet email, un code à 6 chiffres vient de lui être envoyé.');

            return $this->redirectToRoute('app_verify_code');
        }

        return $this->render('security/forgot_password.html.twig', [
            'form' => $form,
        ]);
    }

    // ------------------------------------------------------------------
    // Étape 2 : l'utilisateur saisit le code reçu. Contrôle : code
    // correct ET non expiré (10 minutes), sinon message d'erreur clair.
    // ------------------------------------------------------------------
    #[Route('/mot-de-passe-oublie/code', name: 'app_verify_code', methods: ['GET', 'POST'])]
    public function verifyCode(
        Request $request,
        UtilisateurRepository $utilisateurRepository
    ): Response {
        $email = $request->getSession()->get('reset_email');
        if (!$email) {
            return $this->redirectToRoute('app_forgot_password');
        }

        $form = $this->createForm(VerifyCodeType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $code = $form->get('code')->getData();
            $utilisateur = $utilisateurRepository->findOneBy(['email' => $email]);

            $valide = $utilisateur
                && $utilisateur->getResetToken() === $code
                && $utilisateur->getResetTokenExpiresAt()
                && $utilisateur->getResetTokenExpiresAt() > new \DateTimeImmutable();

            if (!$valide) {
                $form->get('code')->addError(new \Symfony\Component\Form\FormError(
                    'Code incorrect ou expiré. Vérifiez le code reçu par email ou refaites une demande.'
                ));
            } else {
                $request->getSession()->set('reset_verified', true);

                return $this->redirectToRoute('app_reset_password');
            }
        }

        return $this->render('security/verify_code.html.twig', [
            'form' => $form,
            'email' => $email,
        ]);
    }

    // ------------------------------------------------------------------
    // Étape 3 : nouveau mot de passe (uniquement si le code a été
    // vérifié à l'étape précédente).
    // ------------------------------------------------------------------
    #[Route('/mot-de-passe-oublie/nouveau', name: 'app_reset_password', methods: ['GET', 'POST'])]
    public function resetPassword(
        Request $request,
        UtilisateurRepository $utilisateurRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $session = $request->getSession();
        $email = $session->get('reset_email');

        if (!$email || !$session->get('reset_verified')) {
            $this->addFlash('error', 'Veuillez vérifier votre code avant de choisir un nouveau mot de passe.');

            return $this->redirectToRoute('app_forgot_password');
        }

        $utilisateur = $utilisateurRepository->findOneBy(['email' => $email]);
        if (!$utilisateur) {
            return $this->redirectToRoute('app_forgot_password');
        }

        $form = $this->createForm(ResetPasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();

            $utilisateur->setPassword($passwordHasher->hashPassword($utilisateur, $plainPassword));
            $utilisateur->setResetToken(null);
            $utilisateur->setResetTokenExpiresAt(null);
            $entityManager->flush();

            $session->remove('reset_email');
            $session->remove('reset_verified');

            $this->addFlash('success', 'Mot de passe réinitialisé. Vous pouvez maintenant vous connecter.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/reset_password.html.twig', [
            'form' => $form,
        ]);
    }
}
