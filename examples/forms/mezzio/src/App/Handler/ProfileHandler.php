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
use PracticalCode\Forms\Profile\Profile;
use PracticalCode\Forms\Profile\ProfileForm;
use PracticalCode\Forms\Profile\ProfileProviderInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class ProfileHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
        private ProfileProviderInterface $profiles,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $form = $this->forms->get(ProfileForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));
        // Fills the fields now, and receives the new values when they are valid
        $form->bind($this->profiles->current());

        if ($request->getMethod() === 'POST') {
            /** @var array<string, mixed> $data */
            $data = $request->getParsedBody();
            $form->setData($data);

            if ($form->isValid()) {
                /** @var Profile $profile */
                $profile = $form->getData();
                // Save $profile here
                $flash->flash('status', "Saved the profile for {$profile->name}.");

                return new RedirectResponse('/profile', 303);
            }
        }

        return new HtmlResponse($this->renderer->render('forms::profile', [
            'form'   => $form,
            'status' => $flash->getFlash('status'),
        ]));
    }
}
