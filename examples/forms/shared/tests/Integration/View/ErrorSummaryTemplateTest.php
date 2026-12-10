<?php

declare(strict_types=1);

namespace AppTest\Forms\Integration\View;

use AppTest\Forms\Trait\RendersFormTemplatesTrait;
use Laminas\Form\Element\Hidden;
use Laminas\Form\Element\Text;
use Laminas\Form\Fieldset;
use Laminas\Form\Form;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('integration')]
final class ErrorSummaryTemplateTest extends TestCase
{
    use RendersFormTemplatesTrait;

    #[Test]
    public function linksToAFieldInsideFieldsetsAndSaysWhereItIs(): void
    {
        $quantity = new Text('quantity');
        $quantity->setAttribute('id', 'line-1-quantity');
        $line = new Fieldset('0');
        $line->setLabel('Line 1');
        $line->add($quantity);
        $lines = new Fieldset('lines');
        $lines->add($line);
        $form = new Form();
        $form->add($lines);
        $form->setMessages(['lines' => ['0' => ['quantity' => ['Enter a quantity']]]]);

        static::assertStringContainsString(
            '<li><a href="#line-1-quantity">Line 1: Enter a quantity</a></li>',
            $this->summary($form),
        );
    }

    #[Test]
    public function reportsAHiddenFieldWithoutALink(): void
    {
        $form = new Form();
        $form->add(new Hidden('csrf'));
        $form->setMessages(['csrf' => ['Please send the form again']]);

        static::assertStringContainsString('<li>Please send the form again</li>', $this->summary($form));
    }

    #[Test]
    public function showsNothingWhenThereAreNoErrors(): void
    {
        static::assertSame('', $this->summary(new Form()));
    }

    private function summary(Form $form): string
    {
        return $this->formRenderer()->partial('forms::error-summary', ['form' => $form]);
    }
}
