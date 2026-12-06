<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Search;

use ArrayIterator;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Search\ProductSearchForm;

#[Group('unit')]
final class ProductSearchFormTest extends TestCase
{
    private ProductSearchForm $form;

    #[Test]
    public function ignoresValuesItCannotUse(): void
    {
        $this->form->setData(['q' => "\xFF", 'sort' => ['price'], 'in_stock' => '1']);

        static::assertTrue($this->form->isValid());
        static::assertSame(
            ['q' => '', 'categories' => [], 'in_stock' => '1', 'sort' => 'name'],
            $this->form->getData(),
        );
    }

    #[Test]
    public function takesAQueryFromAnIterator(): void
    {
        $this->form->setData(new ArrayIterator(['q' => ' lamp ', 'categories' => ['x' => 'lighting']]));

        static::assertTrue($this->form->isValid());
        static::assertSame(
            ['q' => 'lamp', 'categories' => ['lighting'], 'in_stock' => '0', 'sort' => 'name'],
            $this->form->getData(),
        );
    }

    #[Test]
    public function validatesAnEmptyQueryWithDefaults(): void
    {
        $this->form->setData([]);

        static::assertTrue($this->form->isValid());
        static::assertSame(
            ['q' => '', 'categories' => [], 'in_stock' => '0', 'sort' => 'name'],
            $this->form->getData(),
        );
    }

    #[Override]
    protected function setUp(): void
    {
        $this->form = new ProductSearchForm();
        $this->form->init();
    }
}
