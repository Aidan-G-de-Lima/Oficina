<?php
require_once 'classes/Cliente.php';
require_once 'classes/Carro.php';
require_once 'classes/Produto.php';
require_once 'classes/Servico.php';
require_once 'classes/Funcoes.php';

$cliente = new Cliente("Carlos audio", "145.235.621-12", "55+ 18.5459-2839", "Carlos@email.com", "Rua Tal, Nu. 231 ", "São Paulo", "SP", "01000-000", "Masculino", "1994-05-26");

$carro = new Carro("Chevrolet", "Corsa Hatch", 2016, "WDG-4312", "Cromado");

$produtos = [
    new Produto("Pneu", "Michelin", "Aro 15", 350, 4, "Distribuidora X", "P001", "Pneu para carro leve", "8kg", "Pneus"),
    new Produto("Óleo", "Petrobras", "10W40", 50, 1, "Distribuidora Y", "P002", "Óleo sintético", "1L", "Lubrificantes"),
    new Produto("Motor 2.0 Vectra", "Chevrolet", "Vectra GT-X", 36623, 1, "Distribuidora U", "P003", "Motor Modificado", "145kg", "Motores"),
    new Produto("Aerofolio traseiro hatch", "Chevrolet", "Hatch", 342, 1, "Distribuidora Z", "P004", "Aerofólio", "3kg", "Aerofólios"),
];

$servicos = [
    new Servico("Troca de óleo", "Substituição do óleo do motor", "Carlos", "30min", 100),
    new Servico("Alinhamento", "Alinhamento da suspensão", "João", "45min", 80),
    new Servico("Troca de motor", "Mudança de motor", "Marselo", "1 á 3 dias", 10100),
    new Servico("Montagem de aerofólio", "Colocar um aerofólio", "Roger", "1 á 2 horas", 360),
];

$totalProdutos = calcularTotalProdutos($produtos);
$totalServicos = calcularTotalServicos($servicos);
$totalGeral = $totalProdutos + $totalServicos;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Oficina Tuning</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Dados do Cliente</h1>
        <p><strong>Nome:</strong> <?= $cliente->nome ?></p>
        <p><strong>CPF:</strong> <?= $cliente->cpf ?></p>
        <p><strong>Telefone:</strong> <?= $cliente->telefone ?></p>
        <p><strong>Email:</strong> <?= $cliente->email ?></p>

        <h2>Carro</h2>
        <p><strong>Modelo:</strong> <?= $carro->marca ?> <?= $carro->modelo ?></p>
        <p><strong>Placa:</strong> <?= $carro->placa ?></p>
        <p><strong>Cor:</strong> <?= $carro->cor ?></p>
        <p><strong>Ano:</strong> <?= $carro->ano ?></p>

        <h2>Produtos Utilizados</h2>
        <ul>
            <?php foreach ($produtos as $p): ?>
                <li><?= $p->nome ?> (<?= $p->quantidade ?> un) - R$<?= number_format($p->preco, 2, ',', '.') ?></li>
            <?php endforeach; ?>
        </ul>

        <h2>Serviços Prestados</h2>
        <ul>
            <?php foreach ($servicos as $s): ?>
                <li><?= $s->tipo ?> - R$<?= number_format($s->preco, 2, ',', '.') ?></li>
            <?php endforeach; ?>
        </ul>

        <h2>Valores</h2>
        <p><strong>Total de Produtos:</strong> R$<?= number_format($totalProdutos, 2, ',', '.') ?></p>
        <p><strong>Total de Serviços:</strong> R$<?= number_format($totalServicos, 2, ',', '.') ?></p>
        <p><strong>Total Geral:</strong> R$<?= number_format($totalGeral, 2, ',', '.') ?></p>
    </div>
</body>
</html>