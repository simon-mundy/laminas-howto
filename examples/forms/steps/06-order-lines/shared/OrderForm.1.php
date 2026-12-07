<?php

declare(strict_types=1);

namespace App\Forms\Order;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Collection;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\Hydrator\ReflectionHydrator;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\NotEmpty;
use Laminas\Validator\StringLength;
use Override;

/**
 * Edits an Order and its lines. Bind one before validating
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<Order>
 */
final class OrderForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'reference' => [
                'required'   => true,
                'filters'    => [['name' => StringTrim::class]],
                'validators' => [
                    [
                        'name'                   => NotEmpty::class,
                        'break_chain_on_failure' => true,
                        'options'                => ['messages' => [NotEmpty::IS_EMPTY => 'Enter an order reference']],
                    ],
                    [
                        'name'    => StringLength::class,
                        'options' => [
                            'max'      => 30,
                            'messages' => [StringLength::TOO_LONG => 'The reference must be 30 characters or fewer'],
                        ],
                    ],
                ],
            ],
        ];
    }

    #[Override]
    public function init(): void
    {
        parent::init();

        $this->setHydrator(new ReflectionHydrator());

        $this->add([
            'name'       => 'reference',
            'type'       => Text::class,
            'options'    => ['label' => 'Order reference'],
            'attributes' => ['id' => 'reference', 'required' => true, 'maxlength' => 30],
        ]);

        $this->add([
            'name'    => 'lines',
            'type'    => Collection::class,
            'options' => [
                'count'          => 1,
                'target_element' => ['type' => LineFieldset::class],
            ],
        ]);

        $this->add([
            'name'       => 'save',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Save order'],
        ]);
    }

    /** @return list<LineFieldset> */
    public function lines(): array
    {
        $collection = $this->get('lines');
        $lines      = [];

        foreach ($collection instanceof Collection ? $collection->getFieldsets() : [] as $line) {
            if (! $line instanceof LineFieldset) {
                continue;
            }

            $lines[] = $line;
        }

        return $lines;
    }

    #[Override]
    public function prepare(): static
    {
        parent::prepare();

        foreach ($this->lines() as $index => $line) {
            $line->number($index + 1);
        }

        return $this;
    }
}
