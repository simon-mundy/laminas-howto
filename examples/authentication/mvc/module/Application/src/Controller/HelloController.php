<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Http\Response;
use Laminas\Mvc\Controller\AbstractActionController;

/** @api */
final class HelloController extends AbstractActionController
{
    public function greetAction(): Response
    {
        $response = new Response();
        $response->setContent('Hello');

        return $response;
    }
}
