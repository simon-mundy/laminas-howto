<?php

declare(strict_types=1);

namespace App;

use App\Forms\Register\DemoEmailAvailability;
use App\Forms\Register\EmailAvailabilityInterface;
use App\Forms\Register\RegisterForm;
use App\Forms\Register\RegisterFormFactory;
use App\Handler\RegisterHandler;
use App\Handler\RegisterHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;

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
