<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Order;

use Laminas\Form\Element\Collection;
use Laminas\Form\Form;
use Laminas\Hydrator\ReflectionHydrator;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Order\Line;
use PracticalCode\Forms\Order\LineFieldset;
use PracticalCode\Forms\Order\Order;
use TypeError;

/**
 * Why the order form does more than add a Collection
 */
#[Group('unit')]
final class CollectionDefaultsTest extends TestCase
{
    private const array LINE = ['description' => 'Second', 'quantity' => '1', 'price' => '2.00'];

    private Form $form;

    private Order $order;

    #[Test]
    public function acceptsAnOrderWithNoLinesAtAll(): void
    {
        $this->form->setData(['lines' => []]);

        static::assertTrue($this->form->isValid());
        static::assertSame([], $this->order->lines);
    }

    #[Test]
    public function failsWhenTheLinesAreNotAList(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('populateValues');

        $this->form->setData(['lines' => 'zzz']);
    }

    #[Test]
    public function reusesTheBoundObjectsByPosition(): void
    {
        $first = $this->order->lines[0];
        $this->form->setData(['lines' => [self::LINE]]);
        $this->form->isValid();

        static::assertSame($first, $this->order->lines[0]);
        static::assertSame('Second', $first->description);
    }

    protected function setUp(): void
    {
        $this->order = new Order('R', [new Line('First', 1, '1.00'), new Line('Second', 1, '2.00')]);
        $this->form  = new Form();
        $this->form->setHydrator(new ReflectionHydrator());
        $this->form->add([
            'name'    => 'lines',
            'type'    => Collection::class,
            'options' => ['allow_remove' => true, 'target_element' => ['type' => LineFieldset::class]],
        ]);
        $this->form->bind($this->order);
    }
}
