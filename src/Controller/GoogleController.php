<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GoogleController extends AbstractController
{
        // src/Controller/GoogleController.php
        #[Route('/connect/google', name: 'connect_google_start')]
        public function connectAction(ClientRegistry $clientRegistry) {
            return $clientRegistry->getClient('google')->redirect([], []);
        }

        #[Route('/connect/google/check', name: 'connect_google_check')]
        public function connectCheckAction() {
            // Si llegas aquí, Symfony ya te autenticó, 
            // solo necesitas redirigir al home.
            return $this->redirectToRoute('app_home');
        }
}