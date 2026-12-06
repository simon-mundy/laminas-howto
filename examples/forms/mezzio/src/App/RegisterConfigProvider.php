<?php

declare(strict_types=1);

namespace App;

use App\Handler\RegisterHandler;
use App\Handler\RegisterHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Register\DemoEmailAvailability;
use PracticalCode\Forms\Register\EmailAvailabilityInterface;
use PracticalCode\Forms\Register\RegisterForm;
use PracticalCode\Forms\Register\RegisterFormFactory;

/** @api */
final class RegisterConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases'   => [
                    EmailAvailabilityInterface::class => DemoEmailAvailability::class,
                ],
                'factories' => [
                    DemoEmailAvailability::class => InvokableFactory::class,
                    RegisterHandler::class       => RegisterHandlerFactory::class,
                ],
            ],
            // The form has a dependency, so the form element manager needs a factory for it
            'form_elements' => [
                'factories' => [
                    RegisterForm::class => RegisterFormFactory::class,
                ],
            ],
        ];
    }
}
