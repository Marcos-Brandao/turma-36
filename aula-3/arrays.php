<?php

$escola = [

];

// TIPOS DE ARAYS -> INDEXADOS E ASSOCIATIVOS

// ARRAYS INDEXADOS
// INDICES -> [0], [1], [2], [3], [4]

$alunos = ["Maria", "Joao", "Jose", "Joaquin", "Fernanda"];

$frutas  = ["Uva", "Banana", "Laranja", "Goiaba", "Manga"];

echo "<pre>";
print_r($alunos);
echo "</pre>";

echo "<pre>";
print_r($frutas[2]);
echo "</pre>";

// ARRAYS ASSOCIATIVOS
// ["chave"] => valor

$turmas = [
    "Turma-28" => "Sabado",
    "Turma-35" => "Sabado",
    "Turma-36" => "Segunda e sexta"
]; 

$usuario = [

    "nome" => "Maria",
    "CPF"  => "000.000.000-01",
    "email"=> "ma@email.com",
    "tel"  => "(75)9 9999-9999"
];
 
echo "<pre>";
print_r($turmas);
echo "</pre>";

echo "<pre>";
print_r($usuario);
echo "</pre>";