<?php

$usuarios = [];

while (true) {
   
    $nome = readline('Digite o nome: ');

    if ($nome === "sair") {
        break;
    }
   $idade = readline('Digite a idade: ');
    $usuarios[] = [
        "nome: " => $nome,
        "idade: " => $idade
    ];
  
}
    $json = json_encode($usuarios, JSON_PRETTY_PRINT);
    file_put_contents("usuarios.json", $json);
    
    count($usuarios);

    echo $json . PHP_EOL;

    echo "Total: " . count($usuarios) . PHP_EOL;
    
?>