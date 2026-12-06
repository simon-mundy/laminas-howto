<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use PracticalCode\Forms\Order\Order;
use PracticalCode\Forms\Order\OrderForm;
use PracticalCode\Forms\Order\OrderProviderInterface;

/** @api */
final class OrderController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
        private readonly OrderProviderInterface $orders,
    ) {}

    public function formAction(): Response|ViewModel
    {
        $form = $this->forms->get(OrderForm::class);
        $form->setCsrfGuard($this->guard);
        // Fills the fields now, and receives the new values when they are valid
        $form->bind($this->orders->current());

        /** @var Request $request */
        $request = $this->getRequest();
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        if ($request->isPost()) {
            /** @var Parameters $post */
            $post = $request->getPost();
            $form->setData($post->toArray());

            // Adding or removing a line only shows the form again
            if (! $form->linesWereChanged() && $form->isValid()) {
                /** @var Order $order */
                $order = $form->getData();
                // Save $order here
                $flash->addSuccessMessage("Saved order {$order->reference}. Total: {$order->total()}.");

                return $this->redirect()->toRoute('order')->setStatusCode(303);
            }
        }

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getSuccessMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::order');
    }
}
