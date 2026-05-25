<?php
namespace App\Controller;
 
use App\Model\VeiculoModel;
 
class VeiculoController {
    private VeiculoModel $model;
 
    public function __construct() {
        $this->model = new VeiculoModel();
    }
 
    public function catalogo(): void {
        // Recolher filtros do URL (?marca_id=1&preco_max=20000...)
        $filtros = [
            'marca_id'    => (int) ($_GET['marca_id']    ?? 0) ?: null,
            'combustivel' => $_GET['combustivel']  ?? null,
            'preco_max'   => (float) ($_GET['preco_max'] ?? 0) ?: null,
            'ano_min'     => (int) ($_GET['ano_min']     ?? 0) ?: null,
            'pesquisa'    => trim($_GET['pesquisa']      ?? ''),
        ];
        // Remover filtros vazios:
        $filtros  = array_filter($filtros);
 
        $veiculos = $this->model->listar($filtros);
        $marcas   = $this->model->getMarcas();
        $titulo   = 'Catálogo de Veículos';
        require '../templates/veiculos/catalogo.php';
    }

    public function detalhe(int $id): void {
        $veiculo = $this->model->getById($id);
        if (!$veiculo) {
            http_response_code(404);
            echo '<h1>Veículo não encontrado</h1>';
            return;
        }
        $titulo = 'Detalhe do Veículo';
        require '../templates/veiculos/detalhe.php';
    }
}
