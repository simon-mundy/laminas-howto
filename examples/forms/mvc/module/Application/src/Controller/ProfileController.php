<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Mvc\Plugin\FlashMessenger\FlashMessenger;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use PracticalCode\Forms\Profile\Profile;
use PracticalCode\Forms\Profile\ProfileForm;
use PracticalCode\Forms\Profile\ProfileProviderInterface;

/** @api */
final class ProfileController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
        private readonly ProfileProviderInterface $profiles,
    ) {}

    public function formAction(): Response|ViewModel
    {
        $form = $this->forms->get(ProfileForm::class);
        $form->setCsrfGuard($this->guard);
        // Fills the fields now, and receives the new values when they are valid
        $form->bind($this->profiles->current());

        /** @var Request $request */
        $request = $this->getRequest();
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        if ($request->isPost()) {
            /** @var Parameters $post */
            $post = $request->getPost();
            $form->setData($post->toArray());

            if ($form->isValid()) {
                /** @var Profile $profile */
                $profile = $form->getData();
                // Save $profile here
                $flash->addSuccessMessage("Saved the profile for {$profile->name}.");

                return $this->redirect()->toRoute('profile')->setStatusCode(303);
            }
        }

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getSuccessMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::profile');
    }
}
