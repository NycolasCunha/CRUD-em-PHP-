<?php
require_once "Pessoa.php";

// Passando os parâmetros na ordem correta
$pess = new Pessoa(
    "Beatriz",
    "beatriz@email.com",
    20,
    "093.829.802-94",
    null // ID pode ser nulo se ainda não foi ao banco
);

$pess->setNome("Ana");
echo $pess->getNome();