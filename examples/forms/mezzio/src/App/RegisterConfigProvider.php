<?php

declare(strict_types=1);

namespace App;

use App\Handler\RegisterHandler;
use App\Handler\RegisterHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;
use LaminasHowto\Forms\Register\DemoEmailAvailability;
use LaminasHowto\Forms\Register\EmailAvailabilityInterface;
use LaminasHowto\Forms\Register\RegisterForm;
use LaminasHowto\Forms\Register\RegisterFormFactory;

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
