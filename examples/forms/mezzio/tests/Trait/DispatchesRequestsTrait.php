<?php

declare(strict_types=1);

namespace AppTest\Trait;

use AppTest\TestAsset\InMemorySessionPersistence;
use Laminas\Diactoros\ServerRequest;
use Laminas\Diactoros\UploadedFile;
use Laminas\ServiceManager\ServiceManager;
use Mezzio\Application;
use Mezzio\Session\SessionPersistenceInterface;
use PracticalCode\FormsTest\TestAsset\FakeUpload;

use function array_map;
use function error_reporting;
use function parse_str;

use const E_ALL;

trait DispatchesRequestsTrait
{
    private Application $app;

    /** @return array{status: int, location: string, referrer: string, body: string} */
    protected function request(string $method, string $path, array $post = [], array $files = []): array
    {
        $request = new ServerRequest(
            uri: "http://localhost{$path}",
            method: $method,
        );

        parse_str($request->getUri()->getQuery(), $query);
        $request = $request->withQueryParams($query)->withParsedBody($post)->withUploadedFiles($this->uploads($files));

        // PHPUnit masks warnings during a test, so Mezzio's error handler would drop them instead of failing
        $level = error_reporting(E_ALL);

        try {
            $response = $this->app->handle($request);
        } finally {
            error_reporting($level);
        }

        return [
            'status'   => $response->getStatusCode(),
            'location' => $response->getHeaderLine('Location'),
            'referrer' => $response->getHeaderLine('Referrer-Policy'),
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

    private function uploads(array $files): array
    {
        return array_map(fn(mixed $file): mixed => $file instanceof FakeUpload
            ? new UploadedFile('' === $file->path ? null : $file->path, $file->size(), $file->error, 'photo.png')
            : $this->uploads($file), $files);
    }
}
