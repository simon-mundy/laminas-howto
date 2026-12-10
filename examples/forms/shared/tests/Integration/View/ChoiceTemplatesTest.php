<?php

declare(strict_types=1);

namespace AppTest\Forms\Integration\View;

use AppTest\Forms\Trait\RendersFormTemplatesTrait;
use Laminas\Form\Element\Checkbox;
use Laminas\Form\Element\MultiCheckbox;
use Laminas\Form\Element\Radio;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('integration')]
final class ChoiceTemplatesTest extends TestCase
{
    use RendersFormTemplatesTrait;

    /** @return array<string, array{class-string<MultiCheckbox>, string}> */
    public static function groupTemplates(): array
    {
        return [
            'radios'     => [Radio::class, 'forms::radios'],
            'checkboxes' => [MultiCheckbox::class, 'forms::checkboxes'],
        ];
    }

    #[Test]
    public function connectsACheckboxToItsError(): void
    {
        $checkbox = $this->checkbox();
        $checkbox->setMessages(['Tick the box']);

        $html = $this->formRenderer()->formRow($checkbox, partial: 'forms::checkbox');

        static::assertStringContainsString('aria-invalid="true"', $html);
        static::assertStringContainsString('aria-describedby="agree-error"', $html);
    }

    /** @param class-string<MultiCheckbox> $class */
    #[Test]
    #[DataProvider('groupTemplates')]
    public function describesAGroupInErrorByItsFieldset(string $class, string $template): void
    {
        $group = $this->group($class);
        $group->setMessages(['Choose one']);

        $html = $this->formRenderer()->formRow($group, partial: $template);

        static::assertMatchesRegularExpression('/<fieldset [^>]*aria-describedby="size-error"/', $html);
        static::assertDoesNotMatchRegularExpression('/<input [^>]*aria-describedby/', $html);
        static::assertMatchesRegularExpression('/<input [^>]*aria-invalid="true"/', $html);
    }

    #[Test]
    public function keepsASpaceBetweenACheckboxAndItsLabel(): void
    {
        $html = $this->formRenderer()->formRow($this->checkbox(), partial: 'forms::checkbox');

        static::assertStringContainsString('> <label for="agree">', $html);
    }

    /** @param class-string<MultiCheckbox> $class */
    #[Test]
    #[DataProvider('groupTemplates')]
    public function leavesAGroupWithoutErrorsUndescribed(string $class, string $template): void
    {
        $html = $this->formRenderer()->formRow($this->group($class), partial: $template);

        static::assertStringNotContainsString('aria-', $html);
    }

    private function checkbox(): Checkbox
    {
        $checkbox = new Checkbox('agree');
        $checkbox->setLabel('I agree');
        $checkbox->setAttribute('id', 'agree');

        return $checkbox;
    }

    /** @param class-string<MultiCheckbox> $class */
    private function group(string $class): MultiCheckbox
    {
        $group = new $class('size');
        $group->setLabel('Size');
        $group->setAttribute('id', 'size');
        $group->setValueOptions(['s' => 'Small']);

        return $group;
    }
}
