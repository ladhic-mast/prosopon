<?php

namespace PHPMaker2022\prosoponFNew;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

/**
 * lista_repositorio controller
 */
class ListaRepositorioController extends ControllerBase
{

    public function __invoke(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ListaRepositorio");
    }
}
