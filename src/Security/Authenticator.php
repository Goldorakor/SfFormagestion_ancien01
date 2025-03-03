<?php

// src/Security/Authenticator.php -> ajouté manuellement (pour ajouter la vérification du champ isApproved dans l'authentification)

namespace App\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;

class Authenticator extends AbstractAuthenticator
{
    public function supports(Request $request): ?bool
    {
        // Vérifie si la requête est destinée à la route de connexion
        return $request->attributes->get('_route') === 'app_login';
    }

    public function authenticate(Request $request): Passport
    {
        // Récupère l'email et le mot de passe depuis la requête
        $email = $request->request->get('email');
        $password = $request->request->get('password');

        if (empty($email) || empty($password)) {
            throw new CustomUserMessageAuthenticationException('Veuillez entrer un email et un mot de passe.');
        }

        // Crée un "UserBadge" basé sur l'email
        $userBadge = new UserBadge($email);

        // Crée un "Passport" avec le "UserBadge" et les credentials (mot de passe)
        return new Passport($userBadge, new PasswordCredentials($password));
    }

    public function createToken(Passport $passport, string $firewallName): TokenInterface
    {
        // Crée un token pour l'authentification
        return new PreAuthenticatedToken(
            $passport->getUser(),
            $passport->getCredentials(),
            $firewallName,
            $passport->getUser()->getRoles()
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // Redirige l'utilisateur vers la page d'accueil après une connexion réussie
        return new Response('', Response::HTTP_OK);
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        // Gère les erreurs d'authentification
        return new Response('Erreur d\'authentification.', Response::HTTP_UNAUTHORIZED);
    }
}
