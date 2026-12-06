<?php

declare(strict_types=1);

namespace App;

use App\Forms\Profile\DemoProfileProvider;
use App\Forms\Profile\ProfileForm;
use App\Forms\Profile\ProfileFormFactory;
use App\Forms\Profile\ProfileProviderInterface;
use App\Forms\Register\DemoEmailAvailability;
use App\Forms\Register\EmailAvailabilityInterface;
use App\Handler\ProfileHandler;
use App\Handler\ProfileHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;

/** @api */
final class ProfileConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies'  => [
                'aliases'   => [
                    EmailAvailabilityInterface::class => DemoEmailAvailability::class,
                    ProfileProviderInterface::class   => DemoProfileProvider::class,
                ],
                'factories' => [
                    DemoEmailAvailability::class => InvokableFactory::class,
                    DemoProfileProvider::class   => InvokableFactory::class,
                    ProfileHandler::class        => ProfileHandlerFactory::class,
                ],
            ],
            'form_elements' => [
                'factories' => [
                    ProfileForm::class => ProfileFormFactory::class,
                ],
            ],
        ];
    }
}
