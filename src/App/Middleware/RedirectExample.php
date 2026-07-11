<?php

declare(strict_types=1);

namespace App\Middleware;

use Framework\MiddlewareInterface;
use Framework\Request;
use Framework\RequestHandlerInterface;
use Framework\Response;

class RedirectExample implements MiddlewareInterface
{
    private Response $response;

    public function __construct(Response $response)
    {
        $this->response = $response;
    }

    public function process(Request $request, RequestHandlerInterface $next): Response
    {
        $this->response->redirect("/phpmvc/products/index");

        return $this->response;
    }
}
