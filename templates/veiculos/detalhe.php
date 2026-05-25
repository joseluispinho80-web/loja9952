<?php // templates/veiculos/detalhe.php ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <style>body{font-family:Arial, sans-serif;max-width:800px;margin:20px auto;padding:16px}</style>
</head>
<body>
    <a href="/">← Voltar ao catálogo</a>
    <h1><?= htmlspecialchars($veiculo['marca'].' '.$veiculo['modelo']) ?></h1>
    <p><strong>Ano:</strong> <?= htmlspecialchars($veiculo['ano']) ?></p>
    <p><strong>Quilómetros:</strong> <?= number_format($veiculo['quilometros'],0,',','.') ?> km</p>
    <p><strong>Combustível:</strong> <?= htmlspecialchars($veiculo['combustivel']) ?></p>
    <p><strong>Preço:</strong> <?= number_format($veiculo['preco'],2,',','.') ?> €</p>
    <p><?= htmlspecialchars($veiculo['descricao'] ?? '') ?></p>
</body>
</html>
