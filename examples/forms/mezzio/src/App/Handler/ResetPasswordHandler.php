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
use PracticalCode\Forms\Password\ResetPasswordForm;
use PracticalCode\Forms\Password\ResetTokenLookupInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

use function is_string;

/** @api */
final readonly class ResetPasswordHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
        private ResetTokenLookupInterface $tokens,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        // The token is in the address, so stop browsers passing it on to other pages
        $headers = ['Referrer-Policy' => 'no-referrer'];
        /** @var mixed $token */
        $token   = $request->getQueryParams()['token'] ?? null;
        $account = is_string($token) ? $this->tokens->accountFor($token) : null;

        if (null === $account) {
            return new HtmlResponse($this->renderer->render('forms::reset-expired'), 400, $headers);
        }

        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $form = $this->forms->get(ResetPasswordForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));

        if ($request->getMethod() === 'POST') {
            /** @var array<string, mixed> $post */
            $post = $request->getParsedBody();
            $form->setData($post);

            if ($form->isValid()) {
                // Hash and save the password for $account here, then cancel this token and any others
                // End the account's other sessions and email it to say the password has changed
                $flash->flash('status', 'Your password has been changed. Sign in with your new password.');

                return new RedirectResponse('/login', 303, $headers);
            }
        }

        return new HtmlResponse($this->renderer->render('forms::reset-password', ['form' => $form]), 200, $headers);
    }
}
