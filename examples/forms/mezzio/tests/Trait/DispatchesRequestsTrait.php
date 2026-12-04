<?php

declare(strict_types=1);

namespace AppTest\Trait;

use AppTest\TestAsset\InMemorySessionPersistence;
use Laminas\Diactoros\ServerRequest;
use Laminas\ServiceManager\ServiceManager;
use Mezzio\Application;
use Mezzio\Session\SessionPersistenceInterface;

trait DispatchesRequestsTrait
{
    private Application $app;

    /** @return array{status: int, location: string, body: string} */
    protected function request(string $method, string $path, array $post = []): array
    {
        $request = new ServerRequest(
            uri: "http://localhost{$path}",
            method: $method,
        );

        $response = $this->app->handle($request->withParsedBody($post));

        return [
            'status'   => $response->getStatusCode(),
            'location' => $response->getHeaderLine('Location'),
            'body'     => (string) $response->getBody(),
        ];
    }

    private function bootApplication(): void
    {
        $config                             = require __DIR__ . '/../../config/config.php';
        $dependencies                       = $config['dependencies'];
        $dependencies['services']['config'] = $config;
        unset($dependencies['aliases'][SessionPersistenceInterface::class]);
        unset($dependencies['factories'][SessionPersistenceInterface::class]);
        $dependencies['services'][SessionPersistenceInterface::class] = new InMemorySessionPersistence();

        $this->app = new ServiceManager($dependencies)->get(Application::class);
        (require __DIR__ . '/../../config/pipeline.php')($this->app);
        (require __DIR__ . '/../../config/routes.php')($this->app);
    }
}
