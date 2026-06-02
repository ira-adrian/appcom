<?php

namespace App\Security;

use App\Entity\Usuario;
use App\Repository\UsuarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use KnpU\OAuth2ClientBundle\Security\Authenticator\OAuth2Authenticator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class GoogleAuthenticator extends OAuth2Authenticator
{
    public function __construct(
        private ClientRegistry $clientRegistry,
        private EntityManagerInterface $entityManager,
        private UsuarioRepository $userRepository,
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function supports(Request $request): ?bool
    {
        return $request->getPathInfo() === '/connect/google/check';
    }

    public function authenticate(Request $request): Passport
    {
        $client = $this->clientRegistry->getClient('google');
        $accessToken = $this->fetchAccessToken($client);

        return new SelfValidatingPassport(
            new UserBadge($accessToken->getToken(), function() use ($accessToken, $client) {
                // Obtenemos los datos desde Google
                $googleUser = $client->fetchUserFromToken($accessToken);
                $email = $googleUser->getEmail();
                $googleId = $googleUser->getId();

                // 1. Buscamos al usuario en tu BD por email
                $existingUser = $this->userRepository->findOneBy(['email' => $email]);

                if ($existingUser) {
                    return $existingUser;
                }

                $user = new Usuario();
                $user->setEmail($email);
                $user->setRoles(['ROLE_USER']);

                //Asignamos el ID de Google
                $user->setGoogleId($googleId);
                // Como Google ya validó la identidad, podemos confiar en que el email es real
                $user->setIsVerified(true);
              
                // Si el Usuario tiene campos nombre y foto:
                //$user->setNombre($googleUser->getName());
               // $user->setFotoPerfil($googleUser->getAvatar());

                // Generar una contraseña aleatoria segura y hashearla
                // Esto satisface el requisito NOT NULL de la base de datos
                $randomPassword = bin2hex(random_bytes(20)); // Genera un string aleatorio largo
                $hashedPassword = $this->passwordHasher->hashPassword($user, $randomPassword);
                
                $user->setPassword($hashedPassword);
                
                $this->entityManager->persist($user);
                $this->entityManager->flush();

                return $user;
                
            })
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // Redirigimos al usuario a la página de inicio o donde prefieras
        return new \Symfony\Component\HttpFoundation\RedirectResponse('/appcom/public/inicio');
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new \Symfony\Component\HttpFoundation\Response('Fallo en el inicio de sesión', 403);
    }
}