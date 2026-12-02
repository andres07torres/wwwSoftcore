<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

#[AsEventListener(event: KernelEvents::RESPONSE)]
final class AdminNoIndexListener
{
    public function __invoke(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $path = $event->getRequest()->getPathInfo();

        if (
            str_starts_with($path, '/admin')
            || str_starts_with($path, '/login')
            || str_starts_with($path, '/logout')
        ) {
            $event->getResponse()->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }
    }
}
