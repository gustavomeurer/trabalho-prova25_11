<?php

$descricao = $_GET['descricao'];
$tipo = $_GET['tipo'];
$valor = $_GET['valor'];

$con = new PDO("mysql:host=localhost;dbname=banco2;charset=utf8", "root", "");

$sql = "insert into lancamento (descricao, tipo, valor) values (:descricao, :tipo, :valor)";
$qry = $con->prepare($sql);
$qry->bindParam(":descricao", $descricao, PDO::PARAM_STR);
$qry->bindParam(":tipo", $tipo, PDO::PARAM_STR);
$qry->bindParam(":valor", $valor, PDO::PARAM_STR);
$qry->execute();