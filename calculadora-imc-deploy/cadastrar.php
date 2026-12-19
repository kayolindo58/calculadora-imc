<?php

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: index.php");
    exit;
}

$nome = filter_input(INPUT_POST, 'nome');
$nome = is_string($nome) ? trim($nome): "";

$alturaCM = filter_input(INPUT_POST, 'alturaCM', FILTER_VALIDATE_FLOAT);

$peso = filter_input(INPUT_POST, 'peso', FILTER_VALIDATE_FLOAT);

if($nome === "" || $peso === false || $alturaCM === false || $peso <= 0 || $alturaCM <= 0){
    die("informe os dados válidos");
}

$alturaM = $alturaCM / 100;

$imc = round($peso / ($alturaM * $alturaM), 2);

$sqlinsert = 'INSERT INTO usuarios (nome, alturaCM, peso, imc)
 VALUES (:nome, :alturaCM, :peso, :imc)';

$stmt = $pdo->prepare($sqlinsert);

$stmt->bindValue(':nome', $nome);
$stmt->bindValue(':alturaCM', $alturaCM);
$stmt->bindValue(':peso', $peso);
$stmt->bindValue(':imc', $imc);

$stmt->execute();

header("Location: index.php");
exit;