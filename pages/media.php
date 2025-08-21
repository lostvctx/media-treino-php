<?php

/*para rodar o php passo a passo
1)iniciar o apache
2)colocar a pasta dentro do xampp no htdocs
3) acessar o local host com o browmser acrescido da pasta do seu projeto 
*/


//echo $_POST;
//echo $_GET;

//mostra o conteudo da variavel
// var_dump($_POST);
// var_dump($_GET);

$nome = filter_input(type: INPUT_POST, var_name: "nome", filter: FILTER_UNSAFE_RAW);
$nota1 = filter_input(type: INPUT_GET, var_name: "nota1", filter: FILTER_VALIDATE_FLOAT);
$nota2 = filter_input(type: INPUT_GET, var_name: "nota2", filter: FILTER_VALIDATE_FLOAT);
$nota3 = filter_input(type: INPUT_GET, var_name: "nota3", filter: FILTER_VALIDATE_FLOAT);
$nota4 = filter_input(type: INPUT_GET, var_name: "nota4", filter: FILTER_VALIDATE_FLOAT);


if ($nota1 == false || $nota2 == false || $nota3 == false || $nota4 == false) {
    $mensagem = " <p> ERRO: numeros invalidos! </p>";
} else {
    $media = ($nota1 + $nota2 + $nota3 + $nota4) / 4;

    $mensagem = "<p> nome do aluno => " . $_GET["nome"] . "</p>" .
        "<p> nota do 1° bimestre => " . $_GET["nota1"] . "</p>" .
        "<p> nota do 2° bimestre => " . $_GET["nota2"] . "</p>" .
        "<p> nota do 3° bimestre => " . $_GET["nota3"] . "</p>" .
        "<p> nota do 4° bimestre => " . $_GET["nota4"] . "</p>" .
        " A media do " . $nome . " é : "  . $media;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../css/style.css">
    <title>Media de notas</title>
</head>

<body>

    <div id="resultado">
        <h1>media de notas</h1>
        <?= $mensagem ?>
    </div>
</body>

</html>