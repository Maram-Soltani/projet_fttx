<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Util\TargetPathTrait;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * Authentificateur de connexion "fait maison" : remplace le form_login
 * standard pour que le contrôle de saisie (email obligatoire et bien
 * formé, mot de passe obligatoire) soit assuré côté serveur par le
 * composant Validator de Symfony, et non par les seuls attributs HTML5
 * du navigateur.
 */
class LoginFormAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE = 'app_login';

    public function __construct(
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function authenticate(Request $request): Passport
    {
        $email = trim((string) $request->request->get('_username', ''));
        $password = (string) $request->request->get('_password', '');

        // --- Contrôle de saisie côté Symfony (Validator) ---
        $emailViolations = $this->validator->validate($email, [
            new Assert\NotBlank(message: "L'email est obligatoire."),
            new Assert\Email(message: "Le format de l'email n'est pas valide."),
        ]);
        if (\count($emailViolations) > 0) {
            throw new CustomUserMessageAuthenticationException($emailViolations[0]->getMessage());
        }

        $passwordViolations = $this->validator->validate($password, [
            new Assert\NotBlank(message: 'Le mot de passe est obligatoire.'),
            new Assert\Length(min: 6, minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.'),
        ]);
        if (\count($passwordViolations) > 0) {
            throw new CustomUserMessageAuthenticationException($passwordViolations[0]->getMessage());
        }
        // --- Fin du contrôle de saisie ---

        // Clé de session standard de Symfony pour retenir le dernier
        // email saisi (évite une dépendance de classe qui a changé de
        // namespace selon les versions de Symfony).
        $request->getSession()->set('_security.last_username', $email);

        return new Passport(
            new UserBadge($email),
            new PasswordCredentials($password),
            [new CsrfTokenBadge('authenticate', $request->request->get('_csrf_token'))]
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            return new RedirectResponse($targetPath);
        }

        return new RedirectResponse($this->urlGenerator->generate('app_home'));
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
}
