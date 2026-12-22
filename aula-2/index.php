<?php

$a = "3"; //STRING
$b = 3;  // INT 

// COMPARACAO -> BOOL -> Sempre retora um valor booleano (verdadeiro ou falso).
$igualdade = $a == $b;  //true  | Valor
$identidae = $a === $b; //false | Valor & tipo
$diferente = $a != $b;  //false | valor
$dife_rest = $a !== $b; // true | valor || tipo
$maior = $a > $b;
$menor = $a < $b;
$maior_igual = $a >= $b;
$menor_igal = $a <= $b;

$idade = 19;
$res = $idade >= 18;
var_dump($res);


$nomeProduto = "teclado";
$estoque = 30;

$produtoDisponivel = $estoque > 0;

echo "Produto: " . $nomeProduto . "\n";
var_dump($produtoDisponivel);

//OPERADORES LOGICOS => & -> AND \ || -> OR \ ! -> NOT \ XOR 

$habilitado = true;
$infracao = false;

$podeDirigir = $idade >= 18 && $habilitado === true; 
$multa = $habilitado === false || $infracao === false; 

var_dump(!$multa);

$contaBloquada = true;

$podeEntrar = !$contaBloquada;

// ESTRUTURAS CONDICIONAIS IF -> SE | ELSE -> senao

if(!$estoque > 0){
    echo "Esse produto não esta disponivel! \n";
} else {
    echo "Produto disponivel, boas compras \n";
}

if($idade >= 18){
    echo "maior de idade \n";
} else {
    echo "menor de idade \n";

}

