<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Twig\Environment;

#[AsEventListener(event: KernelEvents::REQUEST, priority: 7)]
class BannedUserListener
{
    public function __construct(
        private TokenStorageInterface $tokenStorage,
        private AuthorizationCheckerInterface $authChecker,
        private Environment $twig
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        // Vérifier toutes les requêtes
        $token = $this->tokenStorage->getToken();
        
        if (!$token || !$token->getUser()) {
            return;
        }

        // Autoriser la déconnexion pour les utilisateurs bannis
        $request = $event->getRequest();
        $route = $request->attributes->get('_route');
        
        if ($route === 'app_logout') {
            return;
        }

        // Si l'utilisateur a ROLE_BANNED, bloquer TOUT sauf logout
        if ($this->authChecker->isGranted('ROLE_BANNED')) {
            // Rendre le template banned
            $html = $this->twig->render('security/banned.html.twig');
            
            $response = new Response($html, Response::HTTP_FORBIDDEN);
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            
            $event->setResponse($response);
            $event->stopPropagation();
        }
    }
}
