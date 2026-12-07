<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Mvc\Plugin\Identity\Exception\RuntimeException;
use Laminas\Mvc\Plugin\Identity\Identity;
use Laminas\View\Model\ViewModel;

/** @api */
final class AccountController extends AbstractActionController
{
    /** @throws RuntimeException If no authentication service is registered. */
    public function showAction(): ViewModel
    {
        /** @var Identity $identity */
        $identity = $this->plugin('identity');
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        $view = new ViewModel([
            'identity' => $identity(),
            'status'   => $flash->getMessages()[0] ?? null,
        ]);

        return $view->setTemplate('auth::account');
    }
}
