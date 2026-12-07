<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Password\ChangePasswordForm;
use App\Forms\Profile\ProfileProviderInterface;
use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;

/** @api */
final class ChangePasswordController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
        private readonly CredentialCheckerInterface $credentials,
        private readonly ProfileProviderInterface $profiles,
    ) {}

    public function formAction(): Response|ViewModel
    {
        // Require a signed-in user before going any further
        $form = $this->forms->get(ChangePasswordForm::class);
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
                /** @var array{current_password: string, password: string} $data */
                $data = $form->getData();

                // Limit repeated attempts here
                if ($this->credentials->check($this->profiles->current()->email, $data['current_password'])) {
                    // Hash and save $data['password'] here, regenerate the session ID and end other sessions
                    $flash->addSuccessMessage('Your password has been changed.');

                    return $this->redirect()->toRoute('change-password')->setStatusCode(303);
                }

                $form->rejectCurrentPassword();
            }
        }

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getSuccessMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::change-password');
    }
}
