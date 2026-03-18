<?php

$alunos = []; //  array para guardar todos

for ($i = 1; $i <= 30; $i++){

    echo "Aluno $i:\n";

    $aluno = readline('Qual o nome do aluno: ');

    $nota1 = readline('Insira a primeira nota: ');
    $nota2 = readline('Insira a segunda nota: ');
    $nota3 = readline('Insira a terceira nota: ');

    $media = ($nota1 + $nota2 + $nota3) / 3;

    if ($media >= 7){
        $situacao = 'Aprovado';
    } else if ($media >= 5){
        $situacao = 'Recuperação';
    } else {
        $situacao = 'Reprovado';
    }

    echo "Aluno: $aluno - $situacao\n";
    //  salvar no array
    $alunos[] = [
        "nome" => $aluno,
        "media" => $media,
        "situacao" => $situacao
    ];
}

$json = json_encode($alunos, JSON_PRETTY_PRINT);
file_put_contents("alunos.json", $json);

echo "Dados salvos em alunos.json\n";

?>