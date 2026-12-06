<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Controller\Plugin\Params;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use PracticalCode\Forms\Password\ResetPasswordForm;
use PracticalCode\Forms\Password\ResetTokenLookupInterface;

use function is_string;

/** @api */
final class ResetPasswordController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
        private readonly ResetTokenLookupInterface $tokens,
    ) {}

    public function formAction(): Response|ViewModel
    {
        /** @var Response $response */
        $response = $this->getResponse();
        // The token is in the address, so stop browsers passing it on to other pages
        $response->getHeaders()->addHeaderLine('Referrer-Policy', 'no-referrer');

        /** @var Params $params */
        $params = $this->plugin('params');
        /** @var mixed $token */
        $token   = $params->fromQuery('token');
        $account = is_string($token) ? $this->tokens->accountFor($token) : null;

        if (null === $account) {
            $response->setStatusCode(400);

            return new ViewModel()->setTemplate('forms::reset-expired');
        }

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
                // Hash and save the password for $account here, then cancel this token and any others
                // End the account's other sessions and email it to say the password has changed
                $flash->addSuccessMessage('Your password has been changed. Sign in with your new password.');

                return $this->redirect()->toRoute('login')->setStatusCode(303);
            }
        }

        return new ViewModel(['form' => $form])->setTemplate('forms::reset-password');
    }
}
