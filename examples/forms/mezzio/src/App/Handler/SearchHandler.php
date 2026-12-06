<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Form\FormElementManager;
use Mezzio\Template\TemplateRendererInterface;
use Override;
use PracticalCode\Forms\Search\ProductCatalogueInterface;
use PracticalCode\Forms\Search\ProductSearchForm;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class SearchHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
        private ProductCatalogueInterface $catalogue,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $form = $this->forms->get(ProductSearchForm::class);
        // No need to ask whether the form was sent: an empty search finds everything
        $form->setData($request->getQueryParams());

        $products = null;
        $term     = '';

        if ($form->isValid()) {
            /** @var array{q: string, categories: list<string>, in_stock: string, sort: string} $criteria */
            $criteria = $form->getData();
            $products = $this->catalogue->search($criteria);
            $term     = $criteria['q'];
        }

        return new HtmlResponse($this->renderer->render('forms::search', [
            'form'     => $form,
            'products' => $products,
            'term'     => $term,
        ]));
    }
}
