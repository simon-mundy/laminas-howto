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
use PracticalCode\Forms\Login\CredentialCheckerInterface;
use PracticalCode\Forms\Password\ChangePasswordForm;
use PracticalCode\Forms\Profile\ProfileProviderInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class ChangePasswordHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
        private CredentialCheckerInterface $credentials,
        private ProfileProviderInterface $profiles,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        // Require a signed-in user before going any further
        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $form = $this->forms->get(ChangePasswordForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));

        if ($request->getMethod() === 'POST') {
            /** @var array<string, mixed> $post */
            $post = $request->getParsedBody();
            $form->setData($post);

            if ($form->isValid()) {
                /** @var array{current_password: string, password: string} $data */
                $data = $form->getData();

                // Limit repeated attempts here
                if ($this->credentials->check($this->profiles->current()->email, $data['current_password'])) {
                    // Hash and save $data['password'] here, regenerate the session ID and end other sessions
                    $flash->flash('status', 'Your password has been changed.');

                    return new RedirectResponse('/change-password', 303);
                }

                $form->rejectCurrentPassword();
            }
        }

        return new HtmlResponse($this->renderer->render('forms::change-password', [
            'form'   => $form,
            'status' => $flash->getFlash('status'),
        ]));
    }
}
