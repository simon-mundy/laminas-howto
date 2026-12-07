<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Search\ProductSearchForm;
use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;

/** @api */
final class SearchController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
    ) {}

    public function formAction(): ViewModel
    {
        /** @var Request $request */
        $request = $this->getRequest();

        /** @var Parameters $query */
        $query = $request->getQuery();
        $form  = $this->forms->get(ProductSearchForm::class);
        $form->setData($query->toArray());

        // Shows what is wrong, if anything is. Searching comes later
        $form->isValid();

        $view = new ViewModel(['form' => $form]);

        return $view->setTemplate('forms::search');
    }
}
