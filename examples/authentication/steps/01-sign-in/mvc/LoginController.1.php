<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Login\LoginForm;
use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\View\Model\ViewModel;

/** @api */
final class LoginController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
    ) {}

    public function formAction(): ViewModel
    {
        $form = $this->forms->get(LoginForm::class);
        $form->setCsrfGuard($this->guard);

        /** @var Request $request */
        $request = $this->getRequest();
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::login');
    }
}
