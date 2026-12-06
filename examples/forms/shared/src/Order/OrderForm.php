<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Order;

use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Collection;
use Laminas\Form\Element\Hidden;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\Hydrator\ReflectionHydrator;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\Between;
use Laminas\Validator\NotEmpty;
use Laminas\Validator\StringLength;
use LogicException;
use Override;
use PracticalCode\Forms\Csrf\AbstractCsrfProtectedForm;
use Traversable;

use function array_key_exists;
use function count;
use function iterator_to_array;
use function sprintf;

/**
 * Edits an Order and its lines. Bind one before validating
 *
 * Lines are added and removed with submit buttons, so no JavaScript is needed. After setData(), ask
 * linesWereChanged(): if it is true, show the form again instead of validating it.
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<Order>
 */
final class OrderForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    public const int MAX_LINES = 20;

    private bool $linesChanged = false;

    /** @var positive-int|null */
    private ?int $removedLine = null;

    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'reference'  => [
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
            'line_count' => [
                'required'      => true,
                'validators'    => [['name' => Between::class, 'options' => ['min' => 0, 'max' => self::MAX_LINES]]],
                'error_message' => sprintf('An order can have up to %d lines', self::MAX_LINES),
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
                'count'        => 1,
                'allow_add'    => true,
                'allow_remove' => true,
                // A line is only its fields, so build new objects instead of reusing them by position
                'create_new_objects' => true,
                'target_element'     => ['type' => LineFieldset::class],
            ],
        ]);

        // Never shown. setData() fills it in, so that too many lines are reported like any other error
        $this->add([
            'name' => 'line_count',
            'type' => Hidden::class,
        ]);

        $this->add([
            'name'       => 'add_line',
            'type'       => Submit::class,
            'attributes' => [
                'id'             => 'add_line',
                'value'          => 'Add another line',
                'class'          => 'secondary',
                'formnovalidate' => 'formnovalidate',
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

    /** True when the last data asked to add or remove a line, rather than to save */
    public function linesWereChanged(): bool
    {
        return $this->linesChanged;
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

    /**
     * The number of the line the last data removed, so the page can say so
     *
     * Show the message in an element with the id "line-removed". It describes the "Add another line" button.
     *
     * @return positive-int|null
     */
    public function removedLine(): ?int
    {
        return $this->removedLine;
    }

    /**
     * @param iterable<mixed, mixed> $data
     * @throws LogicException If there is no line to move to.
     */
    #[Override]
    public function setData(iterable $data): static
    {
        $data  = $data instanceof Traversable ? iterator_to_array($data) : $data;
        $add   = array_key_exists('add_line', $data);
        $lines = SubmittedLines::from($data['lines'] ?? null, self::MAX_LINES);

        if ($add) {
            $lines = $lines->withBlankRow(self::MAX_LINES);
        }

        $this->linesChanged = $add || null !== $lines->removed;
        $this->removedLine  = $lines->removed;

        // The buttons keep their own labels
        unset($data['add_line'], $data['save']);

        parent::setData([
            ...$data,
            'lines'      => $lines->rows,
            'line_count' => $lines->submitted,
        ]);

        // Keeps keyboard and screen reader users where they were working
        if ($add) {
            $this->focusLastLine();
        }

        if (null !== $lines->removed && ! $add) {
            // Describes the focused button, as a live region already on the page may not be announced
            $this->get('add_line')->setAttribute('autofocus', true)->setAttribute('aria-describedby', 'line-removed');
        }

        return $this;
    }

    /** @throws LogicException If there is no line to move to. */
    private function focusLastLine(): void
    {
        $lines = $this->lines();
        $last  = $lines[count($lines) - 1] ?? throw new LogicException('The order has no lines');
        $last->get('description')->setAttribute('autofocus', true);
    }
}
