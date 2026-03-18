<?php

$emailDigitado = readline("Digite o email: ");
$senhaDigitado = readline("Digite a senha: ");

$conteudo = file_get_contents("usuarios.json"); // Ler arquivo JSON 

$usuarios = json_decode($conteudo, true); // Converter para array

$usuarios = $usuarios ?? []; //  Garantir array

$loginValido = false;

// Percorrer usuários
foreach ($usuarios as $usuario) {

    if ( $usuario['email'] == $emailDigitado && $usuario['senha'] == $senhaDigitado) {
        $loginValido = true;
        break;
    }
}
if ($loginValido) {
    echo "Login realizado com sucesso!" . PHP_EOL;
} else {
    echo "Email ou senha incorretos!" . PHP_EOL;
}
?>
