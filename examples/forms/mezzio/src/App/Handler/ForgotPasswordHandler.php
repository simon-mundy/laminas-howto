<?php

declare(strict_types=1);

namespace App\Handler;

use App\Csrf\MezzioCsrfGuard;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Diactoros\Response\RedirectResponse;
use Laminas\Form\FormElementManager;
use Mezzio\Csrf\CsrfGuardInterface;
use Mezzio\Csrf\CsrfMiddleware;
use Mezzio\Flash\FlashMessageMiddleware;
use Mezzio\Flash\FlashMessagesInterface;
use Mezzio\Template\TemplateRendererInterface;
use Override;
use PracticalCode\Forms\Password\ForgotPasswordForm;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class ForgotPasswordHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $form = $this->forms->get(ForgotPasswordForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));

        if ($request->getMethod() === 'POST') {
            /** @var array<string, mixed> $post */
            $post = $request->getParsedBody();
            $form->setData($post);

            if ($form->isValid()) {
                // Limit requests here, per address and per IP address
                // Queue the lookup and the email here, so that every address takes the same time to answer
                $flash->flash(
                    'status',
                    'If an account uses that address, we have sent it a link for choosing a new password.',
                );

                return new RedirectResponse('/forgot-password', 303);
            }
        }

        return new HtmlResponse($this->renderer->render('forms::forgot-password', [
            'form'   => $form,
            'status' => $flash->getFlash('status'),
        ]));
    }
}
