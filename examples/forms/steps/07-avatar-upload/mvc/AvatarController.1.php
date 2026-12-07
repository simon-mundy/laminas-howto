<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Avatar\AvatarForm;
use App\Forms\Csrf\CsrfGuardInterface;
use Laminas\Form\FormElementManager;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\View\Model\ViewModel;

/** @api */
final class AvatarController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
    ) {}

    public function formAction(): ViewModel
    {
        $form = $this->forms->get(AvatarForm::class);
        $form->setCsrfGuard($this->guard);

        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getSuccessMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::avatar');
    }
}
