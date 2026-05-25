<?php
require_once __DIR__ . '/../vendor/autoload.php';

// Carregar .env se existir
$env = @parse_ini_file(__DIR__ . '/../.env');
if ($env && is_array($env)) foreach ($env as $k => $v) $_ENV[$k] = $v;

use App\Database;

echo "Inicializando base de dados...\n";
try {
    $db = Database::getConnection();

    $db->exec("CREATE TABLE IF NOT EXISTS marcas (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS veiculos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        marca_id INTEGER,
        modelo TEXT,
        ano INTEGER,
        quilometros INTEGER DEFAULT 0,
        combustivel TEXT,
        preco REAL DEFAULT 0,
        imagem TEXT,
        descricao TEXT,
        disponivel INTEGER DEFAULT 1,
        criado_em DATETIME DEFAULT (datetime('now')),
        FOREIGN KEY (marca_id) REFERENCES marcas(id)
    )");

    // Inserir dados de exemplo se tabela vazia
    $count = $db->query('SELECT COUNT(*) as c FROM marcas')->fetch();
    if (!$count || $count['c'] == 0) {
        $db->prepare('INSERT INTO marcas (nome) VALUES (:nome)')->execute([':nome' => 'Marca Exemplo']);
        $marcaId = $db->lastInsertId();
        $db->prepare('INSERT INTO veiculos (marca_id, modelo, ano, quilometros, combustivel, preco, imagem, descricao) VALUES (:mid,:mod,:ano,:km,:comb,:preco,:img,:desc)')
            ->execute([
                ':mid' => $marcaId,
                ':mod' => 'Modelo Demo',
                ':ano' => 2020,
                ':km'  => 12345,
                ':comb'=> 'Gasolina',
                ':preco'=> 19999.99,
                ':img' => null,
                ':desc'=> 'Veículo de demonstração inserido automaticamente.'
            ]);
        echo "Dados de exemplo inseridos.\n";
    } else {
        echo "Tabelas já continham dados.\n";
    }

    echo "Concluído.\n";
} catch (Throwable $e) {
    echo 'Erro: ' . $e->getMessage() . "\n";
    exit(1);
}
