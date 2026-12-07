<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Login\LoginForm;
use Laminas\Authentication\AuthenticationService;
use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;

/** @api */
final class LoginController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
        private readonly CredentialCheckerInterface $credentials,
        private readonly AuthenticationService $authentication,
    ) {}

    public function formAction(): Response|ViewModel
    {
        if ($this->authentication->hasIdentity()) {
            return $this->redirect()->toRoute('home')->setStatusCode(303);
        }

        $form = $this->forms->get(LoginForm::class);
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
                /** @var array{email: string, password: string, remember: string} $data */
                $data = $form->getData();

                // Limit repeated attempts here, per account and per IP address
                if ($this->credentials->check($data['email'], $data['password'])) {
                    // Regenerate the session ID, then sign the user in. Honour $data['remember'] here
                    $flash->addSuccessMessage('You are signed in.');

                    return $this->redirect()->toRoute('login')->setStatusCode(303);
                }

                $form->rejectCredentials();
            }
        }

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getSuccessMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::login');
    }
}
