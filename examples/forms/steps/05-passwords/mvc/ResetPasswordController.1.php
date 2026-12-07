<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Password\ResetPasswordForm;
use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;

/** @api */
final class ResetPasswordController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
    ) {}

    public function formAction(): Response|ViewModel
    {
        $form = $this->forms->get(ResetPasswordForm::class);
        $form->setCsrfGuard($this->guard);

        /** @var Request $request */
        $request = $this->getRequest();
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        if ($request->isPost()) {
            /** @var Parameters $post */
            $post = $request->getPost();
            $form->setData($post->toArray());

            if ($form->isValid()) {
                // Hash and save the password here
                // End the account's other sessions and email it to say the password has changed
                $flash->addSuccessMessage('Your password has been changed. Sign in with your new password.');

                return $this->redirect()->toRoute('login')->setStatusCode(303);
            }
        }

        return new ViewModel(['form' => $form])->setTemplate('forms::reset-password');
    }
}
