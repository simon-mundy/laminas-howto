<?php

declare(strict_types=1);

namespace AppTest\Trait;

use App\Auth\AttemptStoreInterface;
use AppTest\Auth\TestAsset\InMemoryAttemptStore;
use AppTest\TestAsset\InMemorySessionPersistence;
use Laminas\Diactoros\ServerRequest;
use Laminas\ServiceManager\ServiceManager;
use Mezzio\Application;
use Mezzio\Session\SessionPersistenceInterface;

use function error_reporting;

use const E_ALL;

trait DispatchesRequestsTrait
{
    private string $address = '203.0.113.1';

    private Application $app;

    private InMemoryAttemptStore $attempts;

    private InMemorySessionPersistence $sessions;

    protected function passTime(int $seconds): void
    {
        $this->attempts->passTime($seconds);
    }

    /** @return array{status: int, location: string, referrer: string, retryAfter: string, body: string} */
    protected function request(string $method, string $path, array $post = [], array $files = []): array
    {
        $request = new ServerRequest(
            serverParams: ['REMOTE_ADDR' => $this->address],
            uri: "http://localhost{$path}",
            method: $method,
        )->withParsedBody($post);

        // PHPUnit masks warnings during a test, so Mezzio's error handler would drop them instead of failing
        $level = error_reporting(E_ALL);

        try {
            $response = $this->app->handle($request);
        } finally {
            error_reporting($level);
        }

        return [
            'status'     => $response->getStatusCode(),
            'location'   => $response->getHeaderLine('Location'),
            'referrer'   => $response->getHeaderLine('Referrer-Policy'),
            'retryAfter' => $response->getHeaderLine('Retry-After'),
            'body'       => (string) $response->getBody(),
        ];
    }

    protected function useAddress(string $address): void
    {
        $this->address = $address;
    }

    private function bootApplication(): void
    {
        $config                             = require __DIR__ . '/../../config/config.php';
        $dependencies                       = $config['dependencies'];
        $dependencies['services']['config'] = $config;
        $this->sessions                     = new InMemorySessionPersistence();
        unset($dependencies['aliases'][SessionPersistenceInterface::class]);
        unset($dependencies['factories'][SessionPersistenceInterface::class]);
        $dependencies['services'][SessionPersistenceInterface::class] = $this->sessions;
        $this->attempts                                               = new InMemoryAttemptStore();
        unset($dependencies['factories'][AttemptStoreInterface::class]);
        $dependencies['services'][AttemptStoreInterface::class] = $this->attempts;

        $this->app = new ServiceManager($dependencies)->get(Application::class);
        (require __DIR__ . '/../../config/pipeline.php')($this->app);
        (require __DIR__ . '/../../config/routes.php')($this->app);
    }
}
