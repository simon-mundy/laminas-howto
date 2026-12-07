<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Contact\ContactForm;
use App\Forms\Csrf\CsrfGuardInterface;
use Laminas\Form\FormElementManager;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

/** @api */
final class ContactController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
    ) {}

    public function formAction(): ViewModel
    {
        $form = $this->forms->get(ContactForm::class);
        $form->setCsrfGuard($this->guard);

        $view = new ViewModel([
            'form' => $form,
        ]);

        return $view->setTemplate('forms::contact');
    }
}
