<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use Laminas\Http\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\Stdlib\Parameters;
use Laminas\View\Model\ViewModel;
use PracticalCode\Forms\Search\ProductCatalogueInterface;
use PracticalCode\Forms\Search\ProductSearchForm;

/** @api */
final class SearchController extends AbstractActionController
{
    public function __construct(
        private readonly FormElementManager $forms,
        private readonly ProductCatalogueInterface $catalogue,
    ) {}

    public function formAction(): Response|ViewModel
    {
        /** @var Request $request */
        $request = $this->getRequest();

        if (! $request->isGet() && ! $request->isHead()) {
            /** @var Response $response */
            $response = $this->getResponse();
            $response->getHeaders()->addHeaderLine('Allow', 'GET, HEAD');

            return $response->setStatusCode(405);
        }

        /** @var Parameters $query */
        $query = $request->getQuery();
        $form  = $this->forms->get(ProductSearchForm::class);
        // No need to ask whether the form was sent: an empty search finds everything
        $form->setData($query->toArray());

        $products = null;
        $term     = '';

        if ($form->isValid()) {
            /** @var array{q: string, categories: list<string>, in_stock: string, sort: string} $criteria */
            $criteria = $form->getData();
            $products = $this->catalogue->search($criteria);
            $term     = $criteria['q'];
        }

        $view = new ViewModel(['form' => $form, 'products' => $products, 'term' => $term]);

        return $view->setTemplate('forms::search');
    }
}
