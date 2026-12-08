<?php

declare(strict_types=1);

namespace ApplicationTest\Trait;

use App\Auth\AttemptStoreInterface;
use AppTest\Auth\TestAsset\InMemoryAttemptStore;
use Laminas\Http\PhpEnvironment\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Application;
use Laminas\Session\Container;
use Laminas\Stdlib\Parameters;

use function parse_str;
use function session_destroy;
use function session_status;

use const PHP_SESSION_ACTIVE;

trait RunsApplicationTrait
{
    private string $address = '203.0.113.1';

    private ?InMemoryAttemptStore $attempts = null;

    protected function passTime(int $seconds): void
    {
        $this->attempts ??= new InMemoryAttemptStore();
        $this->attempts->passTime($seconds);
    }

    /** @return array{status: int, location: string, referrer: string, retryAfter: string, body: string} */
    protected function request(string $method, string $path, array $post = [], array $files = []): array
    {
        $config = require __DIR__ . '/../../config/application.config.php';
        $config['module_listener_options']['config_glob_paths'][] = __DIR__ . '/../config/testing.config.php';

        $application = Application::init($config);

        /** @var Request $request */
        $request = $application->getRequest();
        $request->setMethod($method);
        $request->setUri("http://localhost{$path}");
        $request->setBaseUrl('');
        $request->setPost(new Parameters($post));
        parse_str($request->getUri()->getQuery() ?? '', $query);
        $request->setQuery(new Parameters($query));
        $request->getServer()->set('REMOTE_ADDR', $this->address);

        // Each request builds the application again, so the test keeps the counts between them
        $services = $application->getServiceManager();
        $services->setAllowOverride(true);
        $this->attempts ??= new InMemoryAttemptStore();
        $services->setService(AttemptStoreInterface::class, $this->attempts);
        $application->run();

        /** @var Response $response */
        $response = $application->getMvcEvent()->getResponse();
        $location = $response->getHeaders()->get('Location');
        $referrer = $response->getHeaders()->get('Referrer-Policy');

        $retry = $response->getHeaders()->get('Retry-After');

        $error = $application->getMvcEvent()->getParam('exception');

        if (null !== $error) {
            throw $error;
        }

        return [
            'status'     => $response->getStatusCode(),
            'location'   => false === $location ? '' : $location->getFieldValue(),
            'referrer'   => false === $referrer ? '' : $referrer->getFieldValue(),
            'retryAfter' => false === $retry ? '' : (string) $retry->getFieldValue(),
            'body'       => $response->getContent(),
        ];
    }

    protected function useAddress(string $address): void
    {
        $this->address = $address;
    }

    private function resetSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        $_SESSION = [];
        Container::setDefaultManager(null);
    }
}
