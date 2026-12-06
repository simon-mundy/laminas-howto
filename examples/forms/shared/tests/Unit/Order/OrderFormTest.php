<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Order;

use ArrayIterator;
use Laminas\Form\Element;
use Laminas\Form\Element\Collection;
use Laminas\Form\Fieldset;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Order\Line;
use PracticalCode\Forms\Order\LineFieldset;
use PracticalCode\Forms\Order\Order;
use PracticalCode\Forms\Order\OrderForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;

use function array_fill;
use function array_map;
use function array_values;
use function str_repeat;

#[Group('unit')]
final class OrderFormTest extends TestCase
{
    private const array LINE = ['description' => 'Pen', 'quantity' => '2', 'price' => '1.50'];

    private OrderForm $form;

    private FakeCsrfGuard $guard;

    private Order $order;

    /** @return array<string, array{string, string, string}> */
    public static function lineErrors(): array
    {
        $quantity = 'Enter a quantity as a whole number from 1 to 9999';
        $price    = 'Enter a unit price as an amount, such as 12.50';

        return [
            'no description'    => ['description', ' ', 'Enter a description'],
            'long description'  => [
                'description',
                str_repeat('a', 101),
                'The description must be 100 characters or fewer',
            ],
            'no quantity'       => ['quantity', '', $quantity],
            'zero quantity'     => ['quantity', '0', $quantity],
            'part of a unit'    => ['quantity', '1.5', $quantity],
            'huge quantity'     => ['quantity', '10000', $quantity],
            'no price'          => ['price', '', $price],
            'negative price'    => ['price', '-1', $price],
            'currency symbol'   => ['price', '$1', $price],
            'comma'             => ['price', '1,50', $price],
            'three decimals'    => ['price', '1.505', $price],
            'trailing new line' => ['price', "1\n2", $price],
        ];
    }

    #[Test]
    public function acceptsDataFromAnIterator(): void
    {
        $this->form->setData(new ArrayIterator($this->input([self::LINE])));

        static::assertTrue($this->form->isValid());
    }

    #[Test]
    public function acceptsTheMaximumNumberOfLines(): void
    {
        $this->form->setData($this->input(array_fill(0, OrderForm::MAX_LINES, self::LINE)));

        static::assertTrue($this->form->isValid());
    }

    #[Test]
    public function addsALineAndMovesToIt(): void
    {
        $this->form->setData([...$this->input([self::LINE]), 'add_line' => 'Add another line']);

        static::assertTrue($this->form->linesWereChanged());
        static::assertCount(2, $this->form->lines());
        static::assertTrue($this->form->lines()[1]->get('description')->getAttribute('autofocus'));
    }

    #[Test]
    public function cannotMoveToALineWhenTheLinesWereReplaced(): void
    {
        $this->form->remove('lines');
        $this->form->add(new Element('lines'));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The order has no lines');

        $this->form->setData(['add_line' => 'Add another line']);
    }

    #[Test]
    public function doesNotTreatASaveAsAChangeOfLines(): void
    {
        $this->form->setData($this->input([self::LINE]));

        static::assertFalse($this->form->linesWereChanged());
        static::assertNull($this->form->removedLine());
    }

    #[Test]
    #[DataProvider('lineErrors')]
    public function explainsHowToFixALineWithOneMessage(string $field, string $value, string $message): void
    {
        $this->form->setData($this->input([[...self::LINE, $field => $value]]));
        $this->form->isValid();

        static::assertSame([$message], array_values($this->form->lines()[0]->get($field)->getMessages()));
    }

    #[Test]
    public function fillsALineForEachLineOfTheBoundOrder(): void
    {
        static::assertSame(['First', 'Second'], array_map(
            static fn(LineFieldset $line): mixed => $line->get('description')->getValue(),
            $this->form->lines(),
        ));
    }

    #[Test]
    public function keepsTheButtonLabelsWhateverWasSent(): void
    {
        $this->form->setData([...$this->input([self::LINE]), 'save' => 'Hijacked']);

        static::assertSame('Save order', $this->form->get('save')->getValue());
    }

    #[Test]
    public function listsOnlyLineFieldsets(): void
    {
        $this->form->add(new Element('lines'));

        static::assertSame([], $this->form->lines());
    }

    #[Test]
    public function numbersEachLineAndGivesItsFieldsUniqueIds(): void
    {
        $this->form->prepare();
        $second = $this->form->lines()[1];

        static::assertSame(
            ['Line 2', 'line-2-price', 'Remove line 2'],
            [$second->getLabel(), $second->get('price')->getAttribute('id'), $second->get('remove')->getLabel()],
        );
    }

    #[Test]
    public function refusesMoreLinesThanTheMaximum(): void
    {
        $this->form->setData($this->input(array_fill(0, OrderForm::MAX_LINES + 1, self::LINE)));

        static::assertFalse($this->form->isValid());
        static::assertSame(
            ['An order can have up to 20 lines'],
            array_values($this->form->get('line_count')->getMessages()),
        );
    }

    #[Test]
    public function removesALineAndMovesToTheAddButton(): void
    {
        $this->form->setData($this->input([[...self::LINE, 'remove' => '1'], [...self::LINE, 'description' => 'Ink']]));

        static::assertTrue($this->form->linesWereChanged());
        static::assertSame('Ink', $this->form->lines()[0]->get('description')->getValue());
        static::assertTrue($this->form->get('add_line')->getAttribute('autofocus'));
        static::assertSame(1, $this->form->removedLine());
        static::assertSame('line-removed', $this->form->get('add_line')->getAttribute('aria-describedby'));
    }

    #[Test]
    public function reportsErrorsWhenNoLinesAreSent(): void
    {
        $input = $this->input([]);
        unset($input['lines']);
        $this->form->setData($input);

        static::assertFalse($this->form->isValid());
        static::assertArrayHasKey('lines', $this->form->getMessages());
    }

    #[Test]
    public function skipsAnyOtherFieldsetAmongTheLines(): void
    {
        $collection = $this->form->get('lines');
        static::assertInstanceOf(Collection::class, $collection);
        $collection->add(new Fieldset('other'));

        static::assertCount(2, $this->form->lines());
    }

    #[Test]
    public function survivesFieldsThatAreNotText(): void
    {
        $this->form->setData([...$this->input([]), 'reference' => ['x'], 'lines' => 'zzz']);

        static::assertFalse($this->form->isValid());
        static::assertSame('PO-1', $this->form->get('reference')->getValue());
    }

    #[Test]
    public function writesNewLineObjectsIntoTheBoundOrder(): void
    {
        $original = $this->order->lines[0];
        $this->form->setData($this->input([[...self::LINE, 'description' => '  Pen  ']]));

        static::assertTrue($this->form->isValid());
        static::assertEquals([new Line('Pen', 2, '1.50')], $this->order->lines);
        static::assertNotSame($original, $this->order->lines[0]);
    }

    protected function setUp(): void
    {
        $this->guard = new FakeCsrfGuard();
        $this->order = new Order('PO-1', [new Line('First', 1, '1.00'), new Line('Second', 2, '2.00')]);
        $form        = new OrderForm();
        $form->init();
        $form->setCsrfGuard($this->guard);
        $form->bind($this->order);
        $this->form = $form;
    }

    /**
     * @param list<array<string, string>> $lines
     * @return array<string, mixed>
     */
    private function input(array $lines): array
    {
        return ['csrf' => $this->guard->generate(OrderForm::class), 'reference' => 'PO-1', 'lines' => $lines];
    }
}
