<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Login\LoginForm;
use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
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
    ) {}

    public function formAction(): ViewModel
    {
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

                // The credentials are checked in the next step
            }
        }

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::login');
    }
}
