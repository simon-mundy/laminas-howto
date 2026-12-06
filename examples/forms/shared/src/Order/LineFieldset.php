<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Order;

use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Button;
use Laminas\Form\Element\Text;
use Laminas\Form\Fieldset;
use Laminas\Hydrator\ReflectionHydrator;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\NotEmpty;
use Laminas\Validator\Regex;
use Laminas\Validator\StringLength;
use Override;

/**
 * One line of an order
 *
 * @api
 */
final class LineFieldset extends Fieldset implements InputFilterProviderInterface
{
    private const string QUANTITY = 'Enter a quantity as a whole number from 1 to 9999';

    private const string PRICE = 'Enter a unit price as an amount, such as 12.50';

    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'description' => [
                'required'   => true,
                'filters'    => [['name' => StringTrim::class]],
                'validators' => [
                    [
                        'name'                   => NotEmpty::class,
                        'break_chain_on_failure' => true,
                        'options'                => ['messages' => [NotEmpty::IS_EMPTY => 'Enter a description']],
                    ],
                    [
                        'name'    => StringLength::class,
                        'options' => [
                            'max'      => 100,
                            'messages' => [StringLength::TOO_LONG => 'The description must be 100 characters or fewer'],
                        ],
                    ],
                ],
            ],
            'quantity'    => $this->matching('/\A[1-9][0-9]{0,3}\z/', self::QUANTITY),
            'price'       => $this->matching('/\A(0|[1-9][0-9]{0,5})(\.[0-9]{1,2})?\z/', self::PRICE),
            'remove'      => ['required' => false],
        ];
    }

    #[Override]
    public function init(): void
    {
        $this->setHydrator(new ReflectionHydrator());
        $this->setObject(new Line());

        $this->add([
            'name'       => 'description',
            'type'       => Text::class,
            'options'    => ['label' => 'Description'],
            'attributes' => ['required' => true, 'maxlength' => 100],
        ]);

        // Text with a numeric keyboard: number inputs change value on scrolling, and hide what was mistyped
        $this->add([
            'name'       => 'quantity',
            'type'       => Text::class,
            'options'    => ['label' => 'Quantity'],
            'attributes' => ['required' => true, 'inputmode' => 'numeric', 'maxlength' => 4],
        ]);

        $this->add([
            'name'       => 'price',
            'type'       => Text::class,
            'options'    => ['label' => 'Unit price', 'hint' => 'For example, 12.50.'],
            'attributes' => ['required' => true, 'inputmode' => 'decimal', 'maxlength' => 9],
        ]);

        $this->add([
            'name'       => 'remove',
            'type'       => Button::class,
            'options'    => ['label' => 'Remove line'],
            'attributes' => [
                'type'           => 'submit',
                'value'          => '1',
                'class'          => 'secondary',
                'formnovalidate' => 'formnovalidate',
            ],
        ]);
    }

    /**
     * Gives this line its visible number, and ids that no other line has
     *
     * @param positive-int $number
     */
    public function number(int $number): void
    {
        $this->setLabel("Line {$number}");

        foreach (['description', 'quantity', 'price'] as $name) {
            $this->get($name)->setAttribute('id', "line-{$number}-{$name}");
        }

        $this->get('remove')->setLabel("Remove line {$number}");
    }

    /**
     * @param non-empty-string $pattern
     * @return array{
     *     required: true,
     *     filters: list<array{name: class-string<StringTrim>}>,
     *     validators: list<array{name: class-string<Regex>, options: array{pattern: non-empty-string}}>,
     *     error_message: string
     * }
     */
    private function matching(string $pattern, string $message): array
    {
        return [
            'required'      => true,
            'filters'       => [['name' => StringTrim::class]],
            'validators'    => [['name' => Regex::class, 'options' => ['pattern' => $pattern]]],
            'error_message' => $message,
        ];
    }
}
