<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Security;

final class BannedSubscriber implements EventSubscriberInterface
{
    public function __construct(private Security $security) {}

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => 'onKernelRequest',
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $user = $this->security->getUser();
        if (!$user) {
            return;
        }

        // isGranted marche même si $user est un objet User
        if ($this->security->isGranted('ROLE_BANNED')) {
            // Autorise uniquement login/logout pour éviter boucle infinie
            $path = $event->getRequest()->getPathInfo();
            if (str_starts_with($path, '/logout')) {
                return;
            }

            $event->setResponse(new Response(
                '<h1>Compte banni</h1><p>Votre compte est banni. Contactez un administrateur.</p>',
                403
            ));
        }
    }
}