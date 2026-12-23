<?php

/* 
 - Não ultilizar numerosno inicio da palvara
 - Nao utilizar caracteres especiais
 - Nao ultilizar palavras reservadas

*/
$saudacao = "Olá! "; 
//$nome = readline("Escreva seu nome: ");

//echo $saudacao . $nome . " Seja bem-vindo(a) \n";

// TIPOS DE DADOS -> Tipos das informacoes que podem ser armazenadas. Identifica a informacao.

$aluno = "Maria"; //STRING -> cadeia de caracteres
$idade = 26;      // INT
$altura = 1.70;  // FLOAT

$res = $altura + $idade;
echo $res;

$estudante = false; // BOOL
$vazio = null; //NULL -> nulo

// ARRAY INDEXADO -> identifica os valores em um array simples -> indice = posicao -1

$vazio = "mario";

$frutas  = ["Uva", "Banana", "Laranja", "Goiaba", "Manga"];

$frutas[] = "Jaca";

var_dump($frutas[2]);

// OPERADORES -> ARITMETICOS | COMPARACAO | LOGICOS

$a = "3"; //STRING
$b = 3; // INT

$soma = $a + $b; // 5
$sub  = $a - $b; // -1
$mult = $a * $b; // 6
$div  = $a / $b; // 0.
$rest = $a % $b; // 2
$expo = $a ** $b; // 25


$precoItem = 25.00;
$quantidade = 4;
$descontoFixo = 10.00;
$taxaEntrega = [15.00, 18.00, 20.00];
$amigosParaDividir = 3;

// 1. Multiplicação (*): Calcula o valor dos itens
$subtotal = $precoItem * $quantidade; // 25.00 * 4 = 100.00

// 2. Subtração (-): Aplica o desconto
$comDesconto = $subtotal - $descontoFixo; // 100.00 - 10.00 = 90.00

// 3. Adição (+): Soma a taxa de entrega
$totalGeral = $comDesconto + $taxaEntrega[1]; // 90.00 + 15.00 = 105.00

// 4. Divisão (/): Divide a conta entre os amigos
$valorPorPessoa = $totalGeral / $amigosParaDividir; // 105.00 / 3 = 35.00

// 5. Módulo / Resto (%): Verifica se a quantidade total de itens é par ou ímpar
$restoDivisao = $quantidade % 2; // 4 dividido por 2 dá resto 0 (é par!)

// IMPRIMINDO OS RESULTADOS
echo "Subtotal: R$ " . $subtotal . "\n";
echo "Total com desconto e frete: R$ " . $totalGeral . "\n";
echo "Valor para cada um dos 3 amigos: R$ " . $valorPorPessoa . "\n";
echo "Resto da divisão de itens por 2: " . $restoDivisao;

// COMPARACAO -> BOOL
$igualdade = $a == $b;  //true
$identidae = $a === $b; //false
$diferente = $a != $b;  //false
$dife_rest = $a !== $b; // true

?>