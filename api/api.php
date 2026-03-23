<?php

header("Content-Type: application/json");

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'CLI';

$conteudo = file_get_contents("usuarios.json");
$usuarios = json_decode($conteudo, true) ?? [];

// =========================
// 🔹 GET → LISTAR USUÁRIOS
// =========================
if ($metodo == "GET") {

    echo json_encode($usuarios);
}
// =========================
// 🔹 POST → CRIAR USUÁRIO
// =========================
else if ($metodo == "POST") {

    $dados = file_get_contents("php://input");

    // Convertendo JSON em array
    $novoUsuario = json_decode($dados, true);

    if (!isset($novoUsuario["nome"]) || !isset($novoUsuario["email"])) {
        echo json_encode(["erro" => "Nome e email são obrigatórios"]);
        exit;
    }
    foreach ($usuarios as $u) {
        if ($u["email"] == $novoUsuario["email"]) {
            echo json_encode(["erro" => "Email já cadastrado"]);
            exit;
        }
    }
    $usuarios[] = $novoUsuario;

    file_put_contents("usuarios.json", json_encode($usuarios, JSON_PRETTY_PRINT));

    echo json_encode([
        "mensagem" => "Usuário criado com sucesso"
    ]);
}
// =========================
//  DELETE → REMOVER USUÁRIO
// =========================
else if ($metodo == "DELETE") {

   
    $email = $_GET['email'] ?? null;

    if (!$email) {
        echo json_encode(["erro" => "Email não informado"]);
        exit;
    }

    $novosUsuarios = [];
    $removido = false;

    foreach ($usuarios as $usuario) {

        if ($usuario["email"] != $email) {
            $novosUsuarios[] = $usuario;
        } else {
            $removido = true;
        }
    }

  
    file_put_contents("usuarios.json", json_encode($novosUsuarios, JSON_PRETTY_PRINT));     // Salva novo array
   
    if ($removido) {
        echo json_encode(["mensagem" => "Usuário removido com sucesso"]);
    } else {
        echo json_encode(["erro" => "Usuário não encontrado"]);
    }
}