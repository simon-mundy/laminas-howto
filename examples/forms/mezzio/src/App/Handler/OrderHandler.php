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
use PracticalCode\Forms\Order\Order;
use PracticalCode\Forms\Order\OrderForm;
use PracticalCode\Forms\Order\OrderProviderInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class OrderHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
        private OrderProviderInterface $orders,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var CsrfGuardInterface $guard */
        $guard = $request->getAttribute(CsrfMiddleware::GUARD_ATTRIBUTE);
        /** @var FlashMessagesInterface $flash */
        $flash = $request->getAttribute(FlashMessageMiddleware::FLASH_ATTRIBUTE);

        $form = $this->forms->get(OrderForm::class);
        $form->setCsrfGuard(new MezzioCsrfGuard($guard));
        // Fills the fields now, and receives the new values when they are valid
        $form->bind($this->orders->current());

        if ($request->getMethod() === 'POST') {
            /** @var array<string, mixed> $data */
            $data = $request->getParsedBody();
            $form->setData($data);

            // Adding or removing a line only shows the form again
            if (! $form->linesWereChanged() && $form->isValid()) {
                /** @var Order $order */
                $order = $form->getData();
                // Save $order here
                $flash->flash('status', "Saved order {$order->reference}. Total: {$order->total()}.");

                return new RedirectResponse('/order', 303);
            }
        }

        return new HtmlResponse($this->renderer->render('forms::order', [
            'form'   => $form,
            'status' => $flash->getFlash('status'),
        ]));
    }
}
