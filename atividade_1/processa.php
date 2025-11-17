<?php
$variavel1=(trim($_POST['variavel1']));
$variavel2=(trim($_POST['variavel2']));

$soma = $variavel1 + $variavel2;

$subtracao = $variavel1 - $variavel2;

$multiplicacao = $variavel1 * $variavel2;

$divisao = $variavel1 / $variavel2;

$data = [
    'soma' => $soma,
    'divisao' => $divisao,
    'multiplicacao' => $multiplicacao,
    'subtracao' => $subtracao
];

echo json_encode($data);

