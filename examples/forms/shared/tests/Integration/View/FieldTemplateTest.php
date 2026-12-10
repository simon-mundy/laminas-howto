<?php

declare(strict_types=1);

namespace AppTest\Forms\Integration\View;

use AppTest\Forms\Trait\RendersFormTemplatesTrait;
use Laminas\Form\Element\Text;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('integration')]
final class FieldTemplateTest extends TestCase
{
    use RendersFormTemplatesTrait;

    #[Test]
    public function addsNoIndentationToTheOutput(): void
    {
        $html = $this->formRenderer()->formRow($this->field(), partial: 'forms::field');

        static::assertDoesNotMatchRegularExpression('/(^|>)[ \t]+</m', $html);
    }

    #[Test]
    public function connectsAFieldToItsHintAndError(): void
    {
        $field = $this->field();
        $field->setOption('hint', 'As on your card');
        $field->setMessages(['Enter your name']);

        $html = $this->formRenderer()->formRow($field, partial: 'forms::field');

        static::assertStringContainsString('aria-invalid="true"', $html);
        static::assertStringContainsString('aria-describedby="name-hint&#x20;name-error"', $html);
        static::assertStringContainsString('<p class="hint" id="name-hint">As on your card</p>', $html);
    }

    #[Test]
    public function leavesAFieldWithoutHintOrErrorUndescribed(): void
    {
        $html = $this->formRenderer()->formRow($this->field(), partial: 'forms::field');

        static::assertStringNotContainsString('aria-', $html);
    }

    private function field(): Text
    {
        $field = new Text('name');
        $field->setLabel('Name');
        $field->setAttribute('id', 'name');

        return $field;
    }
}
