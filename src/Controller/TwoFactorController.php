<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Google\GoogleAuthenticatorInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class TwoFactorController extends AbstractController
{   
    #[Route('/2fa/enable', name: 'app_2fa_enable')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function enable2FA(
        GoogleAuthenticatorInterface $googleAuthenticator,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        /** @var \App\Entity\User $user */
        
        // Si pas encore de secret, on en génère un
        if (!$user->isGoogleAuthenticatorEnabled()) {
            $secret = $googleAuthenticator->generateSecret();
            $user->setGoogleAuthenticatorSecret($secret);
            $em->persist($user);
            $em->flush();
        }

        // Génération du QRCode
        $qrCodeUrl = $googleAuthenticator->getQRContent($user);

        return $this->render('security/enable_2fa.html.twig', [
            'qrCodeUrl' => $qrCodeUrl,
            'secret' => $user->getGoogleAuthenticatorSecret(),
        ]);
    }
}
