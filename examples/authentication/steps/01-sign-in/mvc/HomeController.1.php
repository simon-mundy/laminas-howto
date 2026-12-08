<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Mvc\Plugin\Identity\Exception\RuntimeException;
use Laminas\Mvc\Plugin\Identity\Identity;
use Laminas\View\Model\ViewModel;

/** @api */
final class HomeController extends AbstractActionController
{
    /** @throws RuntimeException If no authentication service is registered. */
    public function showAction(): ViewModel
    {
        /** @var Identity $identityPlugin */
        $identityPlugin = $this->plugin('identity');
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        /** @var string|null $identity */
        $identity = $identityPlugin();

        $view = new ViewModel([
            'identity' => $identity,
            'status'   => $flash->getMessages()[0] ?? null,
        ]);

        return $view->setTemplate('auth::home');
    }
}
