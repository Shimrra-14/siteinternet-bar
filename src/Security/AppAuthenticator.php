<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;
use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    
    public const LOGIN_ROUTE = 'app_login';

    public function __construct(
        
        private UrlGeneratorInterface $urlGenerator,
        private UserRepository $userRepository,
        private UserPasswordHasherInterface $passwordHasher
        )
    {
    }

    
    
    

public function authenticate(Request $request): Passport
{
    $email = $request->request->get('_username', '');
    $password = $request->request->get('_password', '');

    $request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, $email);

    // DEBUG : essayer de trouver l'utilisateur manuellement
    $user = $this->userRepository->findOneBy(['email' => $email]);
    if (!$user) {
        throw new \Exception('Utilisateur non trouvé dans la base de données');
    }

    // DEBUG ici pour voir ce qui est comparé
 /* dd([
    'email_saisi' => $email,
    'mot_de_passe_saisi' => $password,
    'mot_de_passe_hash_en_base' => $user->getPassword(),
]); */

     if (!$this->passwordHasher->isPasswordValid($user, $password)) {
        throw new \Exception('Mot de passe invalide');
    }

    return new Passport(
        new UserBadge($email),
        new PasswordCredentials($password),
        [
            new CsrfTokenBadge('authenticate', $request->request->get('_csrf_token')),
            new RememberMeBadge(),
        ]
    );
}




   public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
{
    if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
        return new RedirectResponse($targetPath);
    }

    // Redirection par défaut vers la liste des produits admin
    return new RedirectResponse($this->urlGenerator->generate('app_admin_product_index'));
}


    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }

public function supports(Request $request): bool
{
    return str_starts_with($request->attributes->get('_route', ''), self::LOGIN_ROUTE)
        && $request->isMethod('POST');
}


}
