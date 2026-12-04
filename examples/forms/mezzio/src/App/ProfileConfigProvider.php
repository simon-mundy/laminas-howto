<?php

declare(strict_types=1);

namespace App;

use App\Handler\ProfileHandler;
use App\Handler\ProfileHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;
use LaminasHowto\Forms\Profile\DemoProfileProvider;
use LaminasHowto\Forms\Profile\ProfileForm;
use LaminasHowto\Forms\Profile\ProfileFormFactory;
use LaminasHowto\Forms\Profile\ProfileProviderInterface;
use LaminasHowto\Forms\Register\DemoEmailAvailability;
use LaminasHowto\Forms\Register\EmailAvailabilityInterface;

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
