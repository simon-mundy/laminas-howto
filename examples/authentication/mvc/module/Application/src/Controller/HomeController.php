<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Auth\SignOutForm;
use App\Forms\Csrf\CsrfGuardInterface;
use Laminas\Form\FormElementManager;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Mvc\Plugin\Identity\Exception\RuntimeException;
use Laminas\Mvc\Plugin\Identity\Identity;
use Laminas\View\Model\ViewModel;

/** @api */
final class HomeController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
    ) {}

    /** @throws RuntimeException If no authentication service is registered. */
    public function showAction(): ViewModel
    {
        /** @var Identity $identityPlugin */
        $identityPlugin = $this->plugin('identity');
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        /** @var string|null $identity */
        $identity = $identityPlugin();
        $form     = null;

        if (null !== $identity) {
            $form = $this->forms->get(SignOutForm::class);
            $form->setCsrfGuard($this->guard);
        }

        $view = new ViewModel([
            'identity' => $identity,
            'form'     => $form,
            'status'   => $flash->getMessages()[0] ?? null,
        ]);

        return $view->setTemplate('auth::home');
    }
}
