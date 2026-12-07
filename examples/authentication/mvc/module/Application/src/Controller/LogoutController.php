<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Auth\SignOutForm;
use App\Forms\Csrf\CsrfGuardInterface;
use Laminas\Authentication\AuthenticationService;
use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Session\ManagerInterface;
use Laminas\Stdlib\Parameters;

/** @api */
final class LogoutController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
        private readonly AuthenticationService $authentication,
        private readonly ManagerInterface $session,
    ) {}

    public function submitAction(): Response
    {
        /** @var Request $request */
        $request = $this->getRequest();

        if (! $request->isPost()) {
            /** @var Response $response */
            $response = $this->getResponse();
            $response->getHeaders()->addHeaderLine('Allow', 'POST');

            return $response->setStatusCode(405);
        }

        $form = $this->forms->get(SignOutForm::class);
        $form->setCsrfGuard($this->guard);

        /** @var Parameters $post */
        $post = $request->getPost();
        $form->setData($post->toArray());

        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        if (! $form->isValid()) {
            $flash->addMessage(SignOutForm::EXPIRED);

            return $this->redirect()->toRoute('home')->setStatusCode(303);
        }

        $this->authentication->clearIdentity();
        $this->session->getStorage()->clear();
        $this->session->regenerateId();
        $flash->addMessage('You are signed out.');

        return $this->redirect()->toRoute('home')->setStatusCode(303);
    }
}
