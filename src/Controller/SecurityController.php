<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Google\GoogleAuthenticatorInterface;

class SecurityController extends AbstractController
{


    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {

        //redirection directe sur la page login sans connexion 
        /* if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
         } */

        // obtenir l'erreur de connexion s'il y en a une
        $error = $authenticationUtils->getLastAuthenticationError();
        // dernier nom d'utilisateur saisi par l'utilisateur
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

#[Route('/enable-2fa', name: 'app_enable_2fa')]
    public function enable2FA(GoogleAuthenticatorInterface $googleAuthenticator, EntityManagerInterface $em): Response
{
    /** @var User $user */
    $user = $this->getUser();
    

    if (!$user->isGoogleAuthenticatorEnabled()) {
        $secret = $googleAuthenticator->generateSecret();
        $user->setGoogleAuthenticatorSecret($secret);
        $em->persist($user);
        $em->flush();
    }

    // Génération du QR code
    $qrCodeUrl = $googleAuthenticator->getQRContent($user);

    // === Ici ===
    return $this->render('security/enable_2fa.html.twig', [
        'qrCodeUrl' => $qrCodeUrl,
        'secret' => $user->getGoogleAuthenticatorSecret(),
    ]);
}


}
