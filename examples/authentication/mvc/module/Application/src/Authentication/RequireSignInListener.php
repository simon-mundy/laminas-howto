<?php

declare(strict_types=1);

namespace Application\Authentication;

use App\Auth\ReturnPath;
use Laminas\Authentication\AuthenticationService;
use Laminas\EventManager\AbstractListenerAggregate;
use Laminas\EventManager\EventManagerInterface;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\MvcEvent;
use Laminas\Session\Container;
use Laminas\Session\ManagerInterface;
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
        private readonly ManagerInterface $session,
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

        /** @var Request $request */
        $request = $event->getRequest();

        if ($request->isGet()) {
            $uri   = $request->getUri();
            $query = (string) $uri->getQuery();

            $remembered = new Container(ReturnPath::SESSION_KEY, $this->session);
            $remembered->offsetSet('path', (string) $uri->getPath() . ('' === $query ? '' : "?{$query}"));
        }

        /** @var Response $response */
        $response = $event->getResponse();
        $response->getHeaders()->addHeaderLine('Location', '/login');

        return $response->setStatusCode(303);
    }
}
