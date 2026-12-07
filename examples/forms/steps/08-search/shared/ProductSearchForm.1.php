<?php

declare(strict_types=1);

namespace App\Forms\Search;

use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Search;
use Laminas\Form\Form;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\StringLength;
use Override;

/**
 * Searches and filters a list of products
 *
 * It is sent with GET, so a search can be bookmarked and shared, and it needs no CSRF token. Every
 * field is optional.
 *
 * @api
 *
 * @extends Form<array{q: string, categories: list<string>, in_stock: string, sort: string}>
 */
final class ProductSearchForm extends Form implements InputFilterProviderInterface
{
    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'q' => [
                'required'   => false,
                'filters'    => [['name' => StringTrim::class]],
                'validators' => [
                    [
                        'name'    => StringLength::class,
                        'options' => [
                            'max'      => 100,
                            'messages' => [StringLength::TOO_LONG => 'Search for 100 characters or fewer'],
                        ],
                    ],
                ],
            ],
        ];
    }

    #[Override]
    public function init(): void
    {
        $this->setAttribute('method', 'get');

        $this->add([
            'name'       => 'q',
            'type'       => Search::class,
            'options'    => ['label' => 'Product name'],
            'attributes' => ['id' => 'q', 'maxlength' => 100, 'enterkeyhint' => 'search'],
        ]);
    }
}
