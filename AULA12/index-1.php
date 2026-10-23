<?php

class pessoa{
    public $nome;
    public $idade;
} 
$pessoa01 = new pessoa();

$pessoa01->nome = "platini";
$pessoa01->idade = 23;

echo $pessoa01->nome;

echo $pessoa01->idade;

?>