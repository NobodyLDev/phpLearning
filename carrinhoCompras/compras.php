<?php

$carrinho = [];
$total = 0;

while (true) {
    $nomeProduto = readline('Digite o nome do produto: ');

    if ($nomeProduto === 'Fechar Compra') {
        break;
    }
    $precoProduto = (float)readline('Digite o valor da compra? ');

    $carrinho[] = [
        "nome do Produto" =>  $nomeProduto,
        "Preço do Produto" => $precoProduto
    ];
    $total += $precoProduto;

}
    $json = json_encode($carrinho, JSON_PRETTY_PRINT);
    file_put_contents("carrinho.json", $json);

    echo $json . PHP_EOL;
    echo 'Total da compra: ' .   $total . PHP_EOL;

?>