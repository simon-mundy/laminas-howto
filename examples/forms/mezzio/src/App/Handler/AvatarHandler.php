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
use PracticalCode\Forms\Avatar\AvatarForm;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\UploadedFileInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class AvatarHandler implements RequestHandlerInterface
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

        $form = $this->forms->get(AvatarForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));

        if ($request->getMethod() === 'POST') {
            /** @var array<string, mixed> $fields */
            $fields = $request->getParsedBody() ?? [];

            if ($form->setSubmission($fields, $request->getUploadedFiles()) && $form->isValid()) {
                /** @var array{avatar: UploadedFileInterface} $data */
                $data = $form->getData();
                // Store $data['avatar'] here, under a name you choose, outside the public directory
                $flash->flash('status', "Received your new photo: {$data['avatar']->getSize()} bytes.");

                return new RedirectResponse('/avatar', 303);
            }
        }

        return new HtmlResponse($this->renderer->render('forms::avatar', [
            'form'   => $form,
            'status' => $flash->getFlash('status'),
        ]));
    }
}
