<?php

declare(strict_types=1);

namespace App\Handler;

use App\Auth\SignOutForm;
use App\Csrf\MezzioCsrfGuard;
use Laminas\Diactoros\Response\RedirectResponse;
use Laminas\Form\FormElementManager;
use Mezzio\Csrf\CsrfGuardInterface;
use Mezzio\Csrf\CsrfMiddleware;
use Mezzio\Flash\FlashMessageMiddleware;
use Mezzio\Flash\FlashMessagesInterface;
use Mezzio\Session\SessionInterface;
use Mezzio\Session\SessionMiddleware;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class LogoutHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $form = $this->forms->get(SignOutForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));

        /** @var array<string, mixed> $post */
        $post = $request->getParsedBody();
        $form->setData($post);

        if (! $form->isValid()) {
            $flash->flash('status', SignOutForm::EXPIRED);

            return new RedirectResponse('/', 303);
        }

        /** @var SessionInterface $session */
        $session = $request->getAttribute(SessionMiddleware::SESSION_ATTRIBUTE);
        $session->clear();
        $session->regenerate();
        $flash->flash('status', 'You are signed out.');

        return new RedirectResponse('/', 303);
    }
}
