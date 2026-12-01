<?php

namespace PHPMaker2022\prosoponFNew;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

/**
 * c_exibe_filtro controller
 */
class CExibeFiltroController extends ControllerBase
{

    public function __invoke(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CExibeFiltro");
    }
}
