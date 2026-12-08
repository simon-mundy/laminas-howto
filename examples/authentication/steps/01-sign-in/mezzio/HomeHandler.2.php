<?php

declare(strict_types=1);

namespace App\Handler;

use App\Auth\SignOutForm;
use App\Csrf\MezzioCsrfGuard;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Form\FormElementManager;
use Mezzio\Authentication\AuthenticationInterface;
use Mezzio\Csrf\CsrfGuardInterface;
use Mezzio\Csrf\CsrfMiddleware;
use Mezzio\Flash\FlashMessageMiddleware;
use Mezzio\Flash\FlashMessagesInterface;
use Mezzio\Template\TemplateRendererInterface;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class HomeHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
        private AuthenticationInterface $authentication,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $user = $this->authentication->authenticate($request);
        $form = null;

        if (null !== $user) {
            $form = $this->forms->get(SignOutForm::class);
            $form->setCsrfGuard(new MezzioCsrfGuard($guard));
        }

        return new HtmlResponse($this->renderer->render('auth::home', [
            'identity' => $user?->getIdentity(),
            'form'     => $form,
            'status'   => $flash->getFlash('status'),
        ]));
    }
}
