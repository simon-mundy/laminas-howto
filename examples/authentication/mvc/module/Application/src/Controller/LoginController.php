<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Auth\ReturnPath;
use App\Auth\SignInThrottle;
use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Login\LoginForm;
use Application\Authentication\CredentialAdapter;
use Laminas\Authentication\AuthenticationService;
use Laminas\Authentication\Exception\RuntimeException;
use Laminas\Form\FormElementManager;
use Laminas\Http\PhpEnvironment\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Session\Container;
use Laminas\Session\ManagerInterface;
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
        private readonly ManagerInterface $session,
        private readonly SignInThrottle $throttle,
    ) {}

    /** @throws RuntimeException If the authentication service is not set up. */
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

                /** @var string $address */
                $address = $request->getServer('REMOTE_ADDR', '');

                $wait = $this->throttle->wait($data['email'], $address);

                if ($wait > 0) {
                    $form->get('email')->setMessages([SignInThrottle::refusal($wait)]);

                    /** @var Response $response */
                    $response = $this->getResponse();
                    $response->setStatusCode(429);
                    $response->getHeaders()->addHeaderLine('Retry-After', (string) $wait);

                    return new ViewModel(['form' => $form, 'status' => null])->setTemplate('forms::login');
                }

                $result = $this->authentication->authenticate(
                    new CredentialAdapter($this->credentials, $data['email'], $data['password']),
                );

                if ($result->isValid()) {
                    $this->throttle->succeeded($data['email'], $address);
                    $this->session->regenerateId();
                    $flash->addMessage('You are signed in.');

                    $remembered = new Container(ReturnPath::SESSION_KEY, $this->session);
                    $returnTo   = ReturnPath::from($remembered->offsetGet('path'));
                    $remembered->offsetUnset('path');

                    return $this->redirect()->toUrl($returnTo)->setStatusCode(303);
                }

                $form->rejectCredentials();
            }
        }

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::login');
    }
}
