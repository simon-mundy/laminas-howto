<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Integration\Contact;

use Laminas\Form\ConfigProvider;
use Laminas\ServiceManager\ServiceManager;
use Laminas\View\HelperPluginManager;
use Laminas\View\Renderer\PhpRenderer;
use Laminas\View\Resolver\TemplatePathStack;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Contact\ContactForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;

#[Group('integration')]
final class ContactFormRowTemplateTest extends TestCase
{
    private string $html;

    #[Test]
    public function labelsEveryFieldAndShowsItsErrors(): void
    {
        static::assertStringContainsString('<label for="message">', $this->html);
        static::assertStringContainsString('Your message must be at least 10 characters', $this->html);
    }

    #[Test]
    public function leavesTheAccessibleExtrasToYou(): void
    {
        static::assertStringNotContainsString('aria-invalid', $this->html);
        static::assertStringNotContainsString('aria-describedby', $this->html);
        static::assertStringNotContainsString('Between 10 and 5,000 characters', $this->html);
    }

    #[Override]
    protected function setUp(): void
    {
        $guard = new FakeCsrfGuard();
        $form  = new ContactForm();
        $form->init();
        $form->setCsrfGuard($guard);
        $form->setData([
            'csrf'    => $guard->generate(ContactForm::class),
            'name'    => 'Sam',
            'email'   => 'sam@example.com',
            'message' => 'Hi',
        ]);
        $form->isValid();

        $renderer = new PhpRenderer();
        $renderer->setHelperPluginManager(
            new HelperPluginManager(new ServiceManager(), new ConfigProvider()->getViewHelperConfig()),
        );
        $renderer->setResolver(new TemplatePathStack(['script_paths' => [__DIR__ . '/../../../templates']]));

        $this->html = $renderer->render('comparison/contact-form-row', ['form' => $form]);
    }
}
