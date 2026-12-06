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
use PracticalCode\Forms\Avatar\AvatarForm;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;

/** @api */
final class AvatarController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly CsrfGuardInterface $guard,
    ) {}

    public function formAction(): Response|ViewModel
    {
        $form = $this->forms->get(AvatarForm::class);
        $form->setCsrfGuard($this->guard);

        /** @var Request $request */
        $request = $this->getRequest();
        /** @var FlashMessenger $flash */
        $flash = $this->plugin('flashMessenger');

        if ($request->isPost()) {
            /** @var Parameters $fields */
            $fields = $request->getPost();
            /** @var Parameters $files */
            $files = $request->getFiles();

            if ($form->setSubmission($fields->toArray(), $files->toArray()) && $form->isValid()) {
                /** @var array{avatar: array{tmp_name: string, size: int}} $data */
                $data = $form->getData();
                // Store $data['avatar'] here, under a name you choose, outside the public directory
                $flash->addSuccessMessage("Received your new photo: {$data['avatar']['size']} bytes.");

                return $this->redirect()->toRoute('avatar')->setStatusCode(303);
            }
        }

        $view = new ViewModel([
            'form'   => $form,
            'status' => $flash->getSuccessMessages()[0] ?? null,
        ]);

        return $view->setTemplate('forms::avatar');
    }
}
