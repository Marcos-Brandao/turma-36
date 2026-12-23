# Lista de Exercícios --- Arrays e Revisão de PHP Básico

**Conteúdos:** variáveis, concatenação, operadores aritméticos,
comparação, lógicos (`&&`, `||`, `!`), `if/else`, arrays indexados e
associativos.

**Regras:** Não utilize `elseif`, laços de repetição ou funções. Resolva
usando apenas os recursos estudados. Crie os dados solicitados, exiba os
resultados com `echo` e teste alterando os valores.

## Parte 1 --- Arrays indexados

### 1. Lista de compras

Crie um array indexado `$listaCompras` com cinco produtos. Exiba o
primeiro, o terceiro e o último produto. Altere o segundo item e exiba-o
novamente.

### 2. Preços de produtos

Crie um array `$precos` com `12.50`, `25.00`, `8.90` e `40.00`. Acesse o
primeiro e o terceiro preço, some os valores e exiba os preços
utilizados e o resultado.

### 3. Notas de um aluno

Crie um array `$notas` com quatro notas. Exiba a primeira e a última
nota. Calcule a média utilizando os quatro elementos e mostre o
resultado.

### 4. Cardápio

Crie um array `$cardapio` com os preços: hambúrguer (25), batata (12),
refrigerante (7) e suco (9). Calcule o valor de um pedido com um
hambúrguer e dois refrigerantes.

## Parte 2 --- Arrays associativos

### 5. Cadastro de cliente

Crie `$cliente` com as chaves `nome`, `idade`, `cidade` e `email`.
Preencha com dados fictícios. Exiba nome, idade e cidade. Altere a
cidade e mostre o novo valor.

### 6. Cadastro de produto

Crie `$produto` com `nome`, `preco`, `estoque` e `categoria`. Exiba os
dados. Altere o preço e a quantidade em estoque e exiba os valores
atualizados.

### 7. Dados de um veículo

Crie `$veiculo` com `marca`, `modelo`, `ano`, `diaria` e `disponivel`.
Utilize texto, número, decimal e booleano. Exiba cada informação e
altere o valor da diária.

### 8. Pedido de delivery

Crie `$pedido` com `cliente`, `produto`, `quantidade`, `preco_unitario`
e `taxa_entrega`. Calcule o subtotal (quantidade vezes preço unitário),
some a entrega e mostre o total.

## Parte 3 --- Arrays e condicionais

### 9. Verificação de estoque

Crie `$produto` com nome, estoque e quantidade solicitada. Se o estoque
for maior ou igual à quantidade solicitada, informe que a venda pode ser
realizada e atualize o estoque. Caso contrário, informe que não há
unidades suficientes. Mostre o estoque final.

### 10. Situação do aluno

Crie `$aluno` com nome, nota1 e nota2. Calcule a média. Se for maior ou
igual a 7, exiba que o aluno foi aprovado; caso contrário, informe que
não foi aprovado. Mostre nome e média.

### 11. Desconto para cliente cadastrado

Crie `$cliente` com nome, valor da compra e uma informação booleana
`cadastrado`. Clientes cadastrados recebem R\$ 15 de desconto. Use
`if/else` para aplicar ou não o desconto e mostre o valor final.

### 12. Acesso à plataforma

Crie `$aluno` com nome, idade e `matricula_ativa`. O acesso só é
permitido se a idade for maior ou igual a 16 **e** a matrícula estiver
ativa. Exiba uma mensagem de acesso permitido ou negado.

### 13. Frete grátis

Crie `$pedido` com nome do cliente, valor dos produtos, taxa de entrega
e informação `cliente_vip`. O frete será grátis se o pedido superar R\$
150 **ou** se o cliente for VIP. Caso contrário, cobre a taxa. Calcule e
exiba o total.

## Parte 4 --- Arrays indexados contendo arrays associativos

### 14. Carrinho de compras

Crie um array indexado `$carrinho` contendo três arrays associativos.
Cada produto deve ter `nome`, `preco` e `quantidade`: - Camiseta: R\$
50,00; quantidade 2. - Calça: R\$ 90,00; quantidade 1. - Boné: R\$
35,00; quantidade 3.

Acesse os produtos pelos índices e suas informações pelas chaves.
Calcule o subtotal de cada produto e o total do carrinho. Exiba os
resultados.

### 15. Cadastro de funcionários

Crie `$funcionarios` como array indexado contendo dois arrays
associativos. Cada funcionário terá `nome`, `idade`, `salario` e
`ativo`. - Roberto, 28 anos, salário R\$ 2.500,00, ativo `true`. -
Juliana, 32 anos, salário R\$ 3.200,00, ativo `false`.

Exiba nome e salário de cada funcionário. Verifique individualmente se
cada um está ativo e mostre a mensagem correspondente.

## Desafio final --- Sistema de pedidos de uma lanchonete

Crie um array indexado `$pedido` com três arrays associativos. Cada item
terá `nome`, `preco` e `quantidade`: - Hambúrguer: R\$ 25,00; quantidade
2. - Batata frita: R\$ 12,00; quantidade 1. - Refrigerante: R\$ 7,00;
quantidade 2.

Crie também `$cliente`, um array associativo com `nome` (Gabriel), `vip`
(`true`) e `possui_cupom` (`false`).

O programa deverá: 1. Calcular o subtotal de cada produto e o valor
total dos produtos. 2. Aplicar R\$ 10,00 de desconto se o cliente for
VIP **ou** possuir cupom. Caso contrário, não aplicar desconto. 3.
Conceder frete grátis se o valor dos produtos após o desconto for maior
ou igual a R\$ 60,00. Caso contrário, cobrar R\$ 8,00. 4. Calcular o
total final. 5. Exibir nome do cliente, produtos, subtotal, desconto,
frete e total final.

**Requisitos:** arrays indexados e associativos, acesso por índice e
chave, concatenação, operadores aritméticos, comparação, operador lógico
e `if/else`. Não utilize `elseif`, laços ou funções.
