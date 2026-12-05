<?php

declare(strict_types=1);

use Laminas\ConfigAggregator\ConfigAggregator;

return new ConfigAggregator([
    Laminas\Diactoros\ConfigProvider::class,
    Laminas\Filter\ConfigProvider::class,
    Laminas\Form\ConfigProvider::class,
    Laminas\HttpHandlerRunner\ConfigProvider::class,
    Laminas\Hydrator\ConfigProvider::class,
    Laminas\I18n\ConfigProvider::class,
    Laminas\InputFilter\ConfigProvider::class,
    Laminas\Validator\ConfigProvider::class,
    Mezzio\ConfigProvider::class,
    Mezzio\Csrf\ConfigProvider::class,
    Mezzio\Flash\ConfigProvider::class,
    Mezzio\Helper\ConfigProvider::class,
    Mezzio\LaminasView\ConfigProvider::class,
    Mezzio\Router\ConfigProvider::class,
    Mezzio\Router\FastRouteRouter\ConfigProvider::class,
    Mezzio\Session\ConfigProvider::class,
    Mezzio\Session\Ext\ConfigProvider::class,
    App\ConfigProvider::class,
    App\AvatarConfigProvider::class,
    App\ContactConfigProvider::class,
    App\HelloConfigProvider::class,
    App\LoginConfigProvider::class,
    App\OrderConfigProvider::class,
    App\PasswordConfigProvider::class,
    App\ProfileConfigProvider::class,
    App\RegisterConfigProvider::class,
    App\SearchConfigProvider::class,
])->getMergedConfig();
