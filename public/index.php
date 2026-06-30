<?php

session_start();

setcookie(
    "ultima_pagina",
    $_SERVER['REQUEST_URI'],
    time() + (60 * 60 * 24 * 30),
    "/"
);

require "../vendor/autoload.php";

define('BASE_URL', '/locadora3');

$dispatcher = FastRoute\simpleDispatcher(function (FastRoute\RouteCollector $r) {

    $r->get('/clientes',              'ClienteController@listar');
    $r->get('/clientes/novo',         'ClienteController@novo');
    $r->get('/clientes/{id}/editar',  'ClienteController@editar');
    $r->get('/clientes/{id}',         'ClienteController@buscar');
    $r->post('/clientes/cadastrar',   'ClienteController@cadastrar');
    $r->post('/clientes/{id}/remover','ClienteController@remover');


    $r->get('/veiculos',              'VeiculoController@listar');
    $r->get('/veiculos/novo',         'VeiculoController@novo');
    $r->get('/veiculos/{id}/editar',  'VeiculoController@editar');
    $r->get('/veiculos/{id}',         'VeiculoController@buscar');
    $r->post('/veiculos/cadastrar',   'VeiculoController@cadastrar');
    $r->post('/veiculos/{id}/remover','VeiculoController@remover');


    $r->get('/funcionarios',              'FuncionarioController@listar');
    $r->get('/funcionarios/novo',         'FuncionarioController@novo');
    $r->get('/funcionarios/{id}/editar',  'FuncionarioController@editar');
    $r->get('/funcionarios/{id}',         'FuncionarioController@buscar');
    $r->post('/funcionarios/cadastrar',   'FuncionarioController@cadastrar');
    $r->post('/funcionarios/{id}/remover','FuncionarioController@remover');


    $r->get('/alugueis',              'AluguelController@listar');
    $r->get('/alugueis/novo',         'AluguelController@novo');
    $r->get('/alugueis/{id}',         'AluguelController@buscar');
    $r->post('/alugueis/cadastrar',   'AluguelController@cadastrar');
    $r->post('/alugueis/{id}/remover','AluguelController@remover');


    $r->get('/pagamentos',              'PagamentoController@listar');
    $r->get('/pagamentos/novo',         'PagamentoController@novo');
    $r->get('/pagamentos/{id}',         'PagamentoController@buscar');
    $r->post('/pagamentos/cadastrar',   'PagamentoController@cadastrar');
    $r->post('/pagamentos/{id}/remover','PagamentoController@remover');
});

$uri      = parse_url($_SERVER['REQUEST_URI'])['path'];
$basePath = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$uri      = substr($uri, strlen($basePath)) ?: '/';
$method   = $_SERVER['REQUEST_METHOD'];
$route    = $dispatcher->dispatch($method, $uri);

switch ($route[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo "Rota não encontrada.";
        break;

    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo "Método não permitido.";
        break;

    case FastRoute\Dispatcher::FOUND:
        [$controllerClass, $action] = explode('@', $route[1]);
        $params              = $route[2];
        $controllerNamespace = "controller\\{$controllerClass}";
        $controller          = new $controllerNamespace();
        $controller->$action($params);
        break;
}