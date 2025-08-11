<?php
function calcularTotalProdutos($produtos) {
    $total = 0;
    foreach ($produtos as $produto) {
        $total += $produto->preco * $produto->quantidade;
    }
    return $total;
}

function calcularTotalServicos($servicos) {
    $total = 0;
    foreach ($servicos as $servico) {
        $total += $servico->preco;
    }
    return $total;
}
?>