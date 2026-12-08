<?php

declare(strict_types=1);

namespace App\Handler;

use App\Auth\ReturnPath;
use App\Auth\SignInThrottle;
use App\Csrf\MezzioCsrfGuard;
use App\Forms\Login\LoginForm;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Diactoros\Response\RedirectResponse;
use Laminas\Form\FormElementManager;
use Mezzio\Authentication\AuthenticationInterface;
use Mezzio\Csrf\CsrfGuardInterface;
use Mezzio\Csrf\CsrfMiddleware;
use Mezzio\Flash\FlashMessageMiddleware;
use Mezzio\Flash\FlashMessagesInterface;
use Mezzio\Session\SessionInterface;
use Mezzio\Session\SessionMiddleware;
use Mezzio\Template\TemplateRendererInterface;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class LoginHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
        private AuthenticationInterface $authentication,
        private SignInThrottle $throttle,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        // Asking with GET reads the session only. With POST it would also try the unvalidated body
        if (null !== $this->authentication->authenticate($request->withMethod('GET'))) {
            return new RedirectResponse('/', 303);
        }

        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $form = $this->forms->get(LoginForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));

        if ($request->getMethod() === 'POST') {
            /** @var array<string, mixed> $post */
            $post = $request->getParsedBody();
            $form->setData($post);

            if ($form->isValid()) {
                /** @var array{email: string, password: string, remember: string} $data */
                $data = $form->getData();

                /** @var string $address */
                $address = $request->getServerParams()['REMOTE_ADDR'] ?? '';

                $wait = $this->throttle->wait($data['email'], $address);

                if ($wait > 0) {
                    $form->get('email')->setMessages([SignInThrottle::refusal($wait)]);

                    return new HtmlResponse(
                        $this->renderer->render('forms::login', ['form' => $form, 'status' => null]),
                        429,
                        ['Retry-After' => (string) $wait],
                    );
                }

                if (null !== $this->authentication->authenticate($request->withParsedBody($data))) {
                    $this->throttle->succeeded($data['email'], $address);
                    $flash->flash('status', 'You are signed in.');

                    /** @var SessionInterface $session */
                    $session  = $request->getAttribute(SessionMiddleware::SESSION_ATTRIBUTE);
                    $returnTo = ReturnPath::from($session->get(ReturnPath::SESSION_KEY));
                    $session->unset(ReturnPath::SESSION_KEY);

                    return new RedirectResponse($returnTo, 303);
                }

                $form->rejectCredentials();
            }
        }

        return new HtmlResponse($this->renderer->render('forms::login', [
            'form'   => $form,
            'status' => $flash->getFlash('status'),
        ]));
    }
}
