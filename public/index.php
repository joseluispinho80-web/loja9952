<?php
require_once '../vendor/autoload.php';
$env = @parse_ini_file('../.env');
if ($env && is_array($env)) {
    foreach ($env as $k => $v) $_ENV[$k] = $v;
}
 
use App\Controller\VeiculoController;
 
$uri    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$partes = explode('/', $uri);
$recurso = $partes[0] ?? '';
$acao    = $partes[1] ?? '';
$id      = (int)($partes[2] ?? 0);
 
$ctrl = new VeiculoController();
 
match("$recurso/$acao") {
    '/'          => $ctrl->catalogo(),
    'veiculo/detalhe' => $ctrl->detalhe($id),


    default      => $ctrl->catalogo(),
};
