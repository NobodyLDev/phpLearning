<?php

$numeroSecreto = 42;
$tentativas = [];

while (true){

    $numero = readline("Digite um número: ");

    $tentativas[] = $numero; // 👈 guarda tentativa

    if ($numero > $numeroSecreto){
        echo "Menor\n";
    } 
    else if ($numero < $numeroSecreto){
        echo "Maior\n";
    } 
    else {
        echo "Acertou!\n";
        break;
    }
}

echo "Tentativas: " . count($tentativas) . "\n";

?>