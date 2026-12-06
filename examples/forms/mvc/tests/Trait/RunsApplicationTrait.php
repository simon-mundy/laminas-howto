<?php

declare(strict_types=1);

namespace ApplicationTest\Trait;

use Laminas\Http\PhpEnvironment\Request;
use Laminas\Http\Response;
use Laminas\Mvc\Application;
use Laminas\Session\Container;
use Laminas\Stdlib\Parameters;
use PracticalCode\FormsTest\TestAsset\FakeUpload;

use function array_map;
use function parse_str;
use function session_destroy;
use function session_status;

use const PHP_SESSION_ACTIVE;

trait RunsApplicationTrait
{
    /** @return array{status: int, location: string, referrer: string, body: string} */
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
        $request->setFiles(new Parameters($this->uploads($files)));
        parse_str($request->getUri()->getQuery() ?? '', $query);
        $request->setQuery(new Parameters($query));
        $application->run();

        /** @var Response $response */
        $response = $application->getMvcEvent()->getResponse();
        $location = $response->getHeaders()->get('Location');
        $referrer = $response->getHeaders()->get('Referrer-Policy');

        $error = $application->getMvcEvent()->getParam('exception');

        if (null !== $error) {
            throw $error;
        }

        return [
            'status'   => $response->getStatusCode(),
            'location' => false === $location ? '' : $location->getFieldValue(),
            'referrer' => false === $referrer ? '' : $referrer->getFieldValue(),
            'body'     => $response->getContent(),
        ];
    }

    private function resetSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        $_SESSION = [];
        Container::setDefaultManager(null);
    }

    private function uploads(array $files): array
    {
        return array_map(
            fn(mixed $file): mixed => $file instanceof FakeUpload ? $file->toPhpArray() : $this->uploads($file),
            $files,
        );
    }
}
