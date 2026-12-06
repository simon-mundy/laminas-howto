<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Search;

use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Checkbox;
use Laminas\Form\Element\MultiCheckbox;
use Laminas\Form\Element\Search;
use Laminas\Form\Element\Select;
use Laminas\Form\Form;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\StringLength;
use Override;
use Traversable;

use function array_filter;
use function array_values;
use function is_array;
use function is_string;
use function iterator_to_array;
use function preg_match;

/**
 * Searches and filters a list of products
 *
 * It is sent with GET, so a search can be bookmarked and shared, and it needs no CSRF token. Every
 * field is optional: setData() fills in whatever the query string leaves out, so any request,
 * including one with no query, can be validated.
 *
 * @api
 *
 * @extends Form<array{q: string, categories: list<string>, in_stock: string, sort: string}>
 */
final class ProductSearchForm extends Form implements InputFilterProviderInterface
{
    public const array CATEGORIES = [
        'furniture'  => 'Furniture',
        'lighting'   => 'Lighting',
        'stationery' => 'Stationery',
    ];

    public const array ORDERS = [
        'name'  => 'Name, A to Z',
        'price' => 'Price, lowest first',
    ];

    private const array DEFAULTS = ['q' => '', 'in_stock' => '0', 'sort' => 'name'];

    #[Override]
    public function getInputFilterSpecification(): array
    {
        // Elements with choices are required unless told otherwise
        return [
            'q'          => [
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
            'categories' => ['required' => false, 'error_message' => 'Choose categories from the list'],
            'in_stock'   => ['required' => false, 'error_message' => 'Tick or untick the stock filter'],
            'sort'       => ['required' => false, 'error_message' => 'Choose a sort order from the list'],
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

        $this->add([
            'name'       => 'categories',
            'type'       => MultiCheckbox::class,
            'options'    => ['label' => 'Categories', 'value_options' => self::CATEGORIES],
            'attributes' => ['id' => 'categories'],
        ]);

        $this->add([
            'name' => 'in_stock',
            'type' => Checkbox::class,
            // Without the hidden field, an unticked box adds nothing to the address
            'options'    => ['label' => 'Only show products in stock', 'use_hidden_element' => false],
            'attributes' => ['id' => 'in_stock'],
        ]);

        $this->add([
            'name'       => 'sort',
            'type'       => Select::class,
            'options'    => ['label' => 'Sort by', 'value_options' => self::ORDERS],
            'attributes' => ['id' => 'sort'],
        ]);
    }

    /** @param iterable<mixed, mixed> $data The query string, which can hold anything */
    #[Override]
    public function setData(iterable $data): static
    {
        $data = $data instanceof Traversable ? iterator_to_array($data) : $data;

        /** @var mixed $categories */
        $categories = $data['categories'] ?? [];

        parent::setData([
            ...self::DEFAULTS,
            // A list where one value belongs is ignored, as is text that is not UTF-8
            ...array_filter(
                $data,
                static fn(mixed $value): bool => is_string($value) && preg_match('//u', $value) === 1,
            ),
            // One category can arrive without the brackets that make it a list
            'categories' => is_array($categories) ? array_values($categories) : [$categories],
        ]);

        return $this;
    }
}
