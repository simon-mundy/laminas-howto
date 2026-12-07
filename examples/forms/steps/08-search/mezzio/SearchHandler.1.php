<?php

declare(strict_types=1);

namespace App\Handler;

use App\Forms\Search\ProductSearchForm;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Form\FormElementManager;
use Mezzio\Template\TemplateRendererInterface;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class SearchHandler implements RequestHandlerInterface
{
    public function __construct(
        private FormElementManager $forms,
        private TemplateRendererInterface $renderer,
    ) {}

    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $form = $this->forms->get(ProductSearchForm::class);
        $form->setData($request->getQueryParams());

        // Shows what is wrong, if anything is. Searching comes later
        $form->isValid();

        return new HtmlResponse($this->renderer->render('forms::search', [
            'form' => $form,
        ]));
    }
}
