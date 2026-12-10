<?php

declare(strict_types=1);

namespace AppTest\Forms\Trait;

use Laminas\Form\ConfigProvider;
use Laminas\ServiceManager\ServiceManager;
use Laminas\View\HelperPluginManager;
use Laminas\View\Renderer\PhpRenderer;
use Laminas\View\Resolver\TemplateMapResolver;

trait RendersFormTemplatesTrait
{
    private function formRenderer(): PhpRenderer
    {
        $templates = __DIR__ . '/../../templates';
        $renderer  = new PhpRenderer();
        $renderer->setHelperPluginManager(
            new HelperPluginManager(new ServiceManager(), new ConfigProvider()->getViewHelperConfig()),
        );
        $renderer->setResolver(new TemplateMapResolver([
            'forms::radios'        => "{$templates}/radios.phtml",
            'forms::checkboxes'    => "{$templates}/checkboxes.phtml",
            'forms::checkbox'      => "{$templates}/checkbox.phtml",
            'forms::error-list'    => "{$templates}/error-list.phtml",
            'forms::error-summary' => "{$templates}/error-summary.phtml",
            'forms::field'         => "{$templates}/field.phtml",
        ]));

        return $renderer;
    }
}
