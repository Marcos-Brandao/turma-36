# Lista de Exercícios --- PHP Básico

**Assuntos:** estrutura básica do PHP, criação de variáveis,
concatenação de strings e operadores aritméticos.

## Orientações gerais

-   Resolva os exercícios usando PHP puro.
-   Crie um arquivo `.php` para cada exercício ou resolva todos em um único arquivo, identificando cada questão.
-   Use variáveis para armazenar os dados informados no enunciado. Evite colocar os valores diretamente nos cálculos.
-   Utilize `echo` para apresentar os resultados no terminal.
-   Dê nomes claros às variáveis, como `$precoProduto`, `$quantidade` e   `$valorTotal`.
-   Quando precisar juntar textos com valores de variáveis, utilize o operador de concatenação (`.`).
-   Não é necessário utilizar estruturas condicionais, laços de
    repetição ou funções nesta lista.

------------------------------------------------------------------------

## Exercício 1 --- Cadastro e apresentação de um aluno

Uma escola precisa gerar um pequeno resumo com os dados de cada aluno.
Você deverá criar um programa que armazene as informações de um
estudante e apresente uma mensagem organizada no terminal.

Crie variáveis para armazenar:

-   O nome do aluno;
-   A idade;
-   O curso em que está matriculado;
-   O nome da instituição;
-   O semestre atual.

Depois, utilize `echo` e concatenação de strings para exibir uma
apresentação semelhante a esta:

``` text
===== DADOS DO ALUNO =====
Nome: Ana Souza
Idade: 19 anos
Curso: Desenvolvimento de Sistemas
Instituição: Escola Técnica Central
Semestre: 2º semestre
=========================
```

**O que praticar:** criação de variáveis, atribuição de valores do tipo texto e número, concatenação com `.` e impressão com `echo`.

## Exercício 2 --- Comanda de uma lanchonete

Uma lanchonete deseja calcular o valor de uma comanda. Um cliente pediu
alguns produtos e o atendente precisa saber quanto será cobrado.

Considere os seguintes dados:

-   Cada hambúrguer custa R\$ 18,50;
-   O cliente pediu 2 hambúrgueres;
-   Cada suco custa R\$ 7,00;
-   O cliente pediu 3 sucos.

Crie uma variável para cada preço e quantidade. Em seguida:

1.  Calcule o valor gasto com hambúrgueres, multiplicando o preço pela quantidade.
2.  Calcule o valor gasto com sucos.
3.  Some os dois valores para descobrir o total da comanda.
4.  Exiba o nome de cada produto, a quantidade comprada, o valor parcial de cada item e o total final.

A saída deve ser organizada e conter valores identificados, por exemplo,
`Total da comanda: R$ 58.00`.

**O que praticar:** variáveis numéricas, multiplicação (`*`), adição
(`+`) e concatenação.

## Exercício 3 --- Dividindo a conta entre amigos

Cinco amigos foram a uma pizzaria. A conta ficou em R\$ 142,50 e eles decidiram dividir o valor igualmente.

Crie variáveis para armazenar o valor total da conta e a quantidade de amigos.

Depois, faça o programa:

1.  Divida o valor total pela quantidade de amigos.
2.  Armazene o resultado em uma nova variável.
3.  Exiba uma mensagem informando o valor total da conta, quantas
    pessoas irão dividir e quanto cada pessoa deverá pagar.

Exemplo do formato esperado:

``` text
Valor total: R$ 142.50
Quantidade de pessoas: 5
Valor por pessoa: R$ 28.50
```

**O que praticar:** divisão (`/`), variáveis e concatenação de textos com resultados numéricos.

## Exercício 4 --- Pagamento de um funcionário por hora

Uma empresa paga seus funcionários de acordo com a quantidade de horas trabalhadas. Você deverá criar um programa simples para calcular o pagamento bruto de um funcionário.

Considere:

-   Nome do funcionário: Carlos;
-   Valor recebido por hora: R\$ 22,00;
-   Quantidade de horas trabalhadas no mês: 96.

Crie variáveis para esses dados e calcule o pagamento bruto
multiplicando o valor da hora pela quantidade de horas trabalhadas.

Ao final, apresente um pequeno demonstrativo contendo o nome do
funcionário, o valor da hora, a quantidade de horas trabalhadas e o
pagamento bruto.

**Atenção:** neste exercício, não desconte impostos, benefícios ou
faltas. O objetivo é calcular somente o valor bruto.

**O que praticar:** multiplicação (`*`), variáveis de texto e números e montagem de uma saída legível.

## Exercício 5 --- Compra com desconto e taxa de entrega

Uma loja virtual precisa calcular o valor final de um pedido. O cliente comprou 3 unidades de um produto que custa R\$ 45,00 cada. A loja está oferecendo um desconto fixo de R\$ 20,00 no pedido e cobra R\$ 12,00 de entrega.

Crie variáveis para:

-   Preço unitário do produto;
-   Quantidade comprada;
-   Valor do desconto;
-   Taxa de entrega.

Realize os cálculos nesta ordem:

1.  Multiplique o preço unitário pela quantidade para encontrar o
    subtotal.
2.  Subtraia o desconto do subtotal.
3.  Some a taxa de entrega ao valor com desconto.
4.  Armazene cada etapa em uma variável diferente, para que seja
    possível acompanhar o cálculo.

Exiba o subtotal, o desconto aplicado, o valor após o desconto, a taxa de entrega e o total final do pedido.

**O que praticar:** multiplicação (`*`), subtração (`-`), adição (`+`) e organização dos cálculos em etapas.

## Exercício 6 --- Controle de combustível de uma viagem

Uma pessoa vai viajar de carro e quer estimar quanto gastará com
combustível.

Considere:

-   Distância total da viagem: 360 km;
-   Consumo médio do carro: 12 km por litro;
-   Preço do litro da gasolina: R\$ 5,80.

Crie variáveis para armazenar essas informações.

Depois:

1.  Divida a distância pelo consumo médio para descobrir quantos litros
    serão necessários.
2.  Multiplique a quantidade de litros pelo preço da gasolina para
    calcular o custo estimado.
3.  Exiba a distância da viagem, o consumo médio do veículo, a
    quantidade estimada de litros e o custo total estimado.

**O que praticar:** divisão (`/`), multiplicação (`*`) e concatenação.
Lembre-se de que a quantidade de litros pode ser um número decimal.

## Exercício 7 --- Verificando a divisão de materiais

Uma professora recebeu 27 lápis e precisa distribuí-los igualmente entre 4 alunos. Ela quer saber quantos lápis cada aluno receberá e quantos sobrarão.

Crie variáveis para a quantidade total de lápis e para a quantidade de alunos.

Utilize:

1.  O operador de divisão inteira (`intdiv`) para descobrir quantos
    lápis inteiros cada aluno receberá.
2.  O operador módulo (`%`) para descobrir quantos lápis sobrarão depois da divisão.

Exiba uma mensagem informando a quantidade de lápis por aluno e a
quantidade restante.

**Importante:** o operador `%` não retorna o resultado da divisão. Ele retorna o resto. Neste caso, 27 dividido por 4 tem resto 3.

**O que praticar:** divisão inteira com `intdiv()`, módulo (`%`) e
impressão de resultados.

## Exercício 8 --- Planejamento de uma economia mensal

Uma pessoa quer juntar dinheiro para comprar um computador. Ela já
possui R\$ 350,00 guardados e pretende economizar R\$ 180,00 por mês
durante 6 meses.

Crie variáveis para:

-   Valor que a pessoa já possui;
-   Valor que pretende guardar por mês;
-   Quantidade de meses do planejamento.

Em seguida:

1.  Multiplique o valor mensal pela quantidade de meses para descobrir
    quanto será economizado nesse período.
2.  Some o valor economizado ao dinheiro que a pessoa já possui.
3.  Exiba o saldo inicial, o valor mensal, o período do planejamento, o
    total que será economizado e o saldo final estimado.

**O que praticar:** multiplicação (`*`), adição (`+`) e concatenação.

## Exercício 9 --- Cálculo de média de notas

Um professor precisa calcular a média simples de um aluno em três
avaliações.

Considere as notas:

-   Primeira avaliação: 7,5;
-   Segunda avaliação: 8,0;
-   Terceira avaliação: 6,5.

Crie uma variável para cada nota. Depois:

1.  Some as três notas e armazene o resultado.
2.  Divida a soma por 3 para encontrar a média.
3.  Exiba o nome do aluno, cada nota, a soma das notas e a média final.

**Atenção:** não é necessário informar se o aluno foi aprovado ou
reprovado. Neste exercício, concentre-se apenas nos cálculos e na
apresentação dos dados.

**O que praticar:** adição (`+`), divisão (`/`), variáveis numéricas e concatenação.

## Exercício 10 --- Resumo completo de um pedido

Agora você deverá reunir os conhecimentos da lista em um único cenário.

Uma pessoa está organizando um pedido para um pequeno evento. Ela
comprou:

-   8 caixas de salgados, cada uma por R\$ 32,00;
-   5 garrafas de refrigerante, cada uma por R\$ 9,50;
-   Uma taxa de entrega de R\$ 18,00.

A loja concedeu um desconto fixo de R\$ 25,00. O valor final será
dividido igualmente entre 4 organizadores.

Crie variáveis para armazenar todos os dados do pedido. Depois, faça os cálculos em etapas:

1.  Calcule o subtotal dos salgados.
2.  Calcule o subtotal dos refrigerantes.
3.  Some os subtotais para descobrir o valor dos produtos.
4.  Subtraia o desconto fixo.
5.  Some a taxa de entrega para obter o total final.
6.  Divida o total final entre os 4 organizadores.
7.  Utilize o operador `%` para verificar o resto da divisão da
    quantidade total de unidades compradas por 2. Para isso, some as
    quantidades de caixas e garrafas antes de aplicar o operador.

Ao final, apresente um relatório no terminal com as quantidades, os
valores parciais, o desconto, a entrega, o total final, o valor por
organizador e o resto da divisão da quantidade de unidades por 2.

**O que praticar:** criação e reutilização de variáveis, concatenação,
adição (`+`), subtração (`-`), multiplicação (`*`), divisão (`/`) e
módulo (`%`).

------------------------------------------------------------------------

## Desafio extra --- Personalize um orçamento

Crie seu próprio cenário de orçamento. Pode ser uma compra no mercado, uma viagem, uma festa, uma oficina ou qualquer outra situação cotidiana.

Seu programa deverá:

1.  Ter pelo menos 6 variáveis com dados definidos por você.
2.  Utilizar pelo menos uma operação de cada tipo: adição, subtração, multiplicação, divisão e módulo.
3.  Armazenar os resultados dos cálculos em novas variáveis.
4.  Exibir um relatório organizado com `echo` e concatenação.


Não copie os valores dos exercícios anteriores. Crie uma situação
própria e pense em quais cálculos seriam realmente úteis naquele
contexto.

## Checklist de revisão

Antes de considerar a lista concluída, confira se você:

-   [ ] Abriu e fechou corretamente o código PHP com `<?php`.
-   [ ] Criou variáveis usando `$` e nomes que indiquem o conteúdo
    armazenado.
-   [ ] Utilizou `.` para concatenar textos e variáveis.
-   [ ] Utilizou corretamente `+`, `-`, `*`, `/` e `%`.
-   [ ] Armazenou os resultados dos cálculos em variáveis.
-   [ ] Utilizou `echo` para mostrar os resultados.
-   [ ] Utilizou `\n` para quebrar linhas no terminal.
-   [ ] Conferiu se os cálculos e os valores apresentados fazem sentido.
