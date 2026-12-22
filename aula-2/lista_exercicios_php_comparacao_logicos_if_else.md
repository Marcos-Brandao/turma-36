# Lista de Exercícios --- Operadores de Comparação, Lógicos e Condicionais em PHP

**Conteúdos:** operadores de comparação, operadores lógicos (`&&`, `||`,
`!`) e estruturas condicionais `if` e `else`.

**Orientações gerais:** - Resolva os exercícios utilizando PHP. - Crie
as variáveis indicadas no enunciado e atribua valores para testar o
programa. - Utilize `if` e `else` para tomar decisões. - Por enquanto,
**não utilize `elseif`**. Cada exercício deve ser resolvido apenas com
`if` e `else`. - Sempre que possível, teste o código com valores
diferentes para verificar se todas as situações funcionam. - Exiba
mensagens claras para o usuário usando `echo`.

------------------------------------------------------------------------

## Exercício 1 --- Verificação de maioridade

Um sistema de cadastro precisa verificar se uma pessoa já atingiu a
maioridade.

Crie uma variável chamada `$idade` e atribua a ela uma idade qualquer.

O programa deverá verificar se a idade é maior ou igual a 18.

-   Se a idade for maior ou igual a 18, exiba: `Cadastro permitido.`
-   Caso contrário, exiba:
    `Cadastro não permitido: idade mínima de 18 anos.`

**Requisitos:** utilize o operador `>=` e uma estrutura `if/else`.

## Exercício 2 --- Produto disponível na loja

Uma loja virtual precisa informar se um produto pode ser comprado.

Crie as variáveis:

-   `$nomeProduto`: nome do produto.
-   `$estoque`: quantidade disponível no estoque.

O programa deverá verificar se existe pelo menos uma unidade disponível.

-   Se o estoque for maior que zero, exiba o nome do produto e a
    mensagem `Produto disponível para compra.`
-   Caso contrário, exiba o nome do produto e a mensagem
    `Produto esgotado.`

**Requisitos:** utilize o operador `>` e uma estrutura `if/else`.

## Exercício 3 --- Aprovação de compra com limite disponível

Uma loja permite que um cliente faça uma compra quando o valor da compra
não ultrapassa o limite disponível no cartão.

Crie as variáveis:

-   `$valorCompra`: valor total da compra.
-   `$limiteCartao`: limite disponível no cartão.

O programa deverá comparar os dois valores.

-   Se o valor da compra for menor ou igual ao limite, exiba
    `Compra aprovada!`
-   Caso contrário, exiba `Compra recusada: limite insuficiente.`

**Requisitos:** utilize o operador `<=` e uma estrutura `if/else`.

## Exercício 4 --- Desconto para clientes cadastrados

Uma loja oferece um desconto de R\$ 15,00 para clientes que possuem
cadastro.

Crie as variáveis:

-   `$valorCompra`: valor da compra.
-   `$clienteCadastrado`: informa se o cliente possui cadastro (`true`
    ou `false`).

O programa deverá verificar se o cliente é cadastrado.

-   Se for cadastrado, desconte R\$ 15,00 do valor da compra.
-   Caso contrário, mantenha o valor original.
-   Ao final, exiba o valor que o cliente deverá pagar.

**Requisitos:** utilize `if/else`, comparação lógica e subtração.

## Exercício 5 --- Acesso a uma plataforma de estudos

Uma plataforma de estudos permite o acesso somente a pessoas com 18 anos
ou mais que possuam uma conta cadastrada.

Crie as variáveis:

-   `$idade`: idade do usuário.
-   `$possuiCadastro`: informa se o usuário possui cadastro (`true` ou
    `false`).

O programa deverá verificar as duas condições.

-   Se o usuário tiver 18 anos ou mais **e** possuir cadastro, exiba
    `Acesso autorizado.`
-   Caso contrário, exiba `Acesso negado.`

**Requisitos:** utilize `>=`, o operador lógico `&&` e `if/else`.

## Exercício 6 --- Cupom promocional ou cliente VIP

Uma loja está realizando uma promoção. O cliente poderá receber um
desconto se possuir um cupom promocional **ou** se for um cliente VIP.

Crie as variáveis:

-   `$possuiCupom`: informa se o cliente possui um cupom (`true` ou
    `false`).
-   `$clienteVip`: informa se o cliente é VIP (`true` ou `false`).
-   `$valorCompra`: valor da compra.

O desconto será de R\$ 20,00.

-   Se possuir cupom ou for cliente VIP, aplique o desconto.
-   Caso contrário, mantenha o valor original.
-   Exiba o valor final da compra.

**Requisitos:** utilize o operador lógico `||`, `if/else` e subtração.

## Exercício 7 --- Verificação de horário de funcionamento

Uma pequena loja funciona das 8h às 18h.

Crie uma variável chamada `$horaAtual` e atribua a ela um número inteiro
representando a hora atual, no formato de 24 horas.

O programa deverá verificar se a loja está dentro do horário de
funcionamento.

-   Se a hora for maior ou igual a 8 **e** menor que 18, exiba
    `Loja aberta.`
-   Caso contrário, exiba `Loja fechada.`

**Requisitos:** utilize `>=`, `<`, `&&` e `if/else`.

## Exercício 8 --- Frete grátis

Um aplicativo de delivery oferece frete grátis para pedidos acima de R\$
100,00.

Crie as variáveis:

-   `$valorPedido`: valor dos produtos.
-   `$taxaEntrega`: valor normal da entrega.

O programa deverá verificar o valor do pedido.

-   Se o pedido for maior que R\$ 100,00, o frete deverá ser igual a
    zero.
-   Caso contrário, o cliente deverá pagar a taxa de entrega.
-   Ao final, calcule e exiba o valor total do pedido, incluindo o
    frete.

**Requisitos:** utilize `>`, `if/else`, adição e atribuição de valores.

## Exercício 9 --- Verificação de estoque para uma venda

Uma loja recebeu um pedido de um cliente e precisa verificar se possui
unidades suficientes para concluir a venda.

Crie as variáveis:

-   `$estoque`: quantidade de unidades disponíveis.
-   `$quantidadeSolicitada`: quantidade que o cliente deseja comprar.

O programa deverá verificar se o estoque é suficiente.

-   Se o estoque for maior ou igual à quantidade solicitada, informe que
    a venda foi aprovada e atualize o estoque, subtraindo a quantidade
    vendida.
-   Caso contrário, informe que não existe estoque suficiente e mantenha
    a quantidade original.

Ao final, exiba a quantidade restante no estoque.

**Requisitos:** utilize `>=`, `if/else` e subtração.

## Exercício 10 --- Conta bloqueada

Um sistema precisa verificar se um usuário pode entrar em sua conta.

Crie a variável:

-   `$contaBloqueada`: informa se a conta está bloqueada (`true` ou
    `false`).

O programa deverá verificar essa informação.

-   Se a conta **não** estiver bloqueada, exiba `Acesso permitido.`
-   Caso contrário, exiba `Acesso negado: conta bloqueada.`

**Requisitos:** utilize o operador lógico `!` e uma estrutura `if/else`.

## Exercício 11 --- Divisão de uma conta entre amigos

Três amigos foram almoçar e decidiram dividir a conta igualmente.
Entretanto, o restaurante só permite dividir o pagamento quando o número
de participantes é maior que zero.

Crie as variáveis:

-   `$valorConta`: valor total da conta.
-   `$quantidadeAmigos`: quantidade de pessoas que irão dividir a conta.

O programa deverá verificar se a quantidade de amigos é maior que zero.

-   Se for, calcule quanto cada pessoa deverá pagar e exiba o resultado.
-   Caso contrário, exiba
    `Não é possível dividir a conta: quantidade de pessoas inválida.`

**Requisitos:** utilize `>`, `if/else` e divisão. A divisão só deve
acontecer depois da verificação.

## Exercício 12 --- Desconto por valor mínimo e cadastro

Uma loja oferece R\$ 25,00 de desconto quando o cliente realiza uma
compra de pelo menos R\$ 150,00 e possui cadastro.

Crie as variáveis:

-   `$valorCompra`: valor total da compra.
-   `$clienteCadastrado`: informa se o cliente possui cadastro (`true`
    ou `false`).

O programa deverá verificar se as duas regras foram atendidas.

-   Se a compra for maior ou igual a R\$ 150,00 **e** o cliente possuir
    cadastro, aplique o desconto de R\$ 25,00.
-   Caso contrário, não aplique desconto.
-   Exiba o valor final da compra.

**Requisitos:** utilize `>=`, `&&`, `if/else` e subtração.

## Exercício 13 --- Entrada gratuita ou paga

Um evento permite entrada gratuita para pessoas com menos de 12 anos
**ou** com 60 anos ou mais. As demais pessoas precisam pagar R\$ 30,00.

Crie as variáveis:

-   `$idade`: idade do participante.
-   `$valorEntrada`: valor da entrada.

O programa deverá verificar se a pessoa tem direito à gratuidade.

-   Se tiver menos de 12 anos ou 60 anos ou mais, defina o valor da
    entrada como zero e exiba `Entrada gratuita.`
-   Caso contrário, mantenha o valor de R\$ 30,00 e exiba
    `Entrada paga.`
-   Ao final, mostre o valor da entrada.

**Requisitos:** utilize `<`, `>=`, `||` e `if/else`.

## Exercício 14 --- Validação de senha

Um sistema possui uma senha cadastrada e precisa verificar se a senha
digitada pelo usuário está correta.

Crie as variáveis:

-   `$senhaCorreta`: senha cadastrada no sistema.
-   `$senhaDigitada`: senha informada pelo usuário.

O programa deverá comparar as duas informações.

-   Se as senhas forem iguais, exiba `Acesso liberado.`
-   Caso contrário, exiba `Senha incorreta.`

**Requisitos:** utilize o operador `===` ou `==` e uma estrutura
`if/else`. Experimente também comparar um número inteiro com uma string
para observar a diferença entre `==` e `===`.

## Exercício 15 --- Sistema de venda de ingressos

Uma bilheteria precisa verificar se uma pessoa pode comprar um ingresso
para determinado evento.

Crie as variáveis:

-   `$idade`: idade do comprador.
-   `$possuiDocumento`: informa se a pessoa possui documento (`true` ou
    `false`).
-   `$valorIngresso`: valor do ingresso, inicialmente R\$ 50,00.
-   `$quantidadeIngressos`: quantidade de ingressos desejada.

Regras:

-   A compra só poderá ser realizada se a pessoa tiver 18 anos ou mais
    **e** possuir documento.
-   Se as duas condições forem atendidas, calcule o valor total
    multiplicando o preço pela quantidade de ingressos e exiba
    `Compra autorizada.`
-   Caso contrário, exiba `Compra não autorizada.`
-   Não realize o cálculo da compra quando o acesso não for autorizado.

**Requisitos:** utilize `>=`, `&&`, `if/else` e multiplicação.

------------------------------------------------------------------------

## Desafio extra --- Sistema de delivery completo

Uma lanchonete deseja automatizar parte do processo de fechamento dos
pedidos.

Crie as variáveis:

-   `$nomeCliente`: nome do cliente.
-   `$valorPedido`: valor dos produtos.
-   `$taxaEntrega`: taxa normal de entrega.
-   `$clienteVip`: informa se o cliente é VIP (`true` ou `false`).
-   `$possuiCupom`: informa se o cliente possui cupom (`true` ou
    `false`).

O sistema deverá seguir estas regras:

1.  Se o pedido for maior que R\$ 100,00 **ou** o cliente for VIP, ele
    terá direito a frete grátis.
2.  Caso contrário, deverá pagar a taxa de entrega.
3.  Se possuir cupom, receberá R\$ 10,00 de desconto no valor dos
    produtos.
4.  Calcule o total final somando o valor dos produtos com o frete e
    considerando o desconto.
5.  Exiba o nome do cliente, o valor dos produtos após o desconto, o
    valor do frete e o total final.

**Requisitos:** utilize operadores de comparação, `&&` ou `||` quando
necessário, `if/else` e operadores aritméticos.

**Atenção:** organize o código para que cada regra seja verificada
corretamente e para que os descontos não sejam aplicados indevidamente.
