<?php

$email = readline("Digite o email: ");
$senha = readline("Digite a senha: ");

$conteudo = file_get_contents("usuarios.json");
$usuarios = json_decode($conteudo, true); // Converter para array
$usuarios = $usuarios ?? []; // Garantir que é array

$usuarios[] = [
    "email" => $email,
    "senha" => $senha
];

$novoConteudo = json_encode($usuarios, JSON_PRETTY_PRINT); // Converter para JSON

file_put_contents("usuarios.json", $novoConteudo);
echo "Usuário cadastrado com sucesso!" . PHP_EOL;

?>