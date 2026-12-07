<?php

declare(strict_types=1);

namespace Application\Authentication;

use Laminas\Authentication\AuthenticationService;
use Laminas\EventManager\AbstractListenerAggregate;
use Laminas\EventManager\EventManagerInterface;
use Laminas\Http\Response;
use Laminas\Mvc\MvcEvent;
use Override;

/**
 * Guards every route whose defaults include requires_sign_in
 *
 * @api
 */
final class RequireSignInListener extends AbstractListenerAggregate
{
    public function __construct(
        private readonly AuthenticationService $authentication,
    ) {}

    #[Override]
    public function attach(EventManagerInterface $events, $priority = 1): void
    {
        // A negative priority runs after the route has been matched
        $this->listeners[] = $events->attach(MvcEvent::EVENT_ROUTE, $this->onRoute(...), -100);
    }

    public function onRoute(MvcEvent $event): ?Response
    {
        if (true !== $event->getRouteMatch()?->getParam('requires_sign_in') || $this->authentication->hasIdentity()) {
            return null;
        }

        /** @var Response $response */
        $response = $event->getResponse();
        $response->getHeaders()->addHeaderLine('Location', '/login');

        return $response->setStatusCode(303);
    }
}
