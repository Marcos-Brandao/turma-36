# 🧠 Desafio 1 — Boletim escolar

> **Nível:** intermediário · **Tempo estimado:** 1h a 2h30 · **Entrega:** `boletim.php` nesta pasta, no seu repositório

Estamos um tempo sem aula, então aqui vai um desafio para esquentar a cabeça e fixar o que já vimos no Módulo 1.

**Você vai usar apenas o que já estudamos:** variáveis, tipos de dados, `echo`, operadores (aritméticos, de comparação e lógicos), concatenação e `if / elseif / else`.

---

## 🎯 O desafio em uma frase

Dadas as **4 notas bimestrais** de um aluno e a **nota exigida**, descubra a situação de cada bimestre, a média final, a situação do ano e a porcentagem de aproveitamento, e **exiba tudo no terminal com `echo`**, terminando com uma **mensagem final** personalizada.

> ⚠️ **O objetivo NÃO é desenhar a tabela.** A tabela abaixo serve só para você visualizar os dados e os resultados esperados. O que importa é a **lógica** do programa e as informações exibidas.

---

## 📊 A tabela de referência

![Tabela de referência do boletim](tabela-exemplo.png)

### Como ler as cores (usadas apenas para fins didáticos)

| Cor da célula | Significa |
|---------------|-----------|
| 🟦 **Azul** | Nome do dado (o "rótulo") |
| ⬜ **Branco** (com valor) | Dado que **nós informamos**. Você guarda em **variáveis** |
| 🟩 **Cinza** | **Resultado** calculado por você, usando operadores e lógica que já vimos |

### Os dados de entrada (células brancas)

| Dado | Valor |
|------|-------|
| 1º bimestre | `5.6` |
| 2º bimestre | `7.8` |
| 3º bimestre | `5.0` |
| 4º bimestre | `9.3` |
| Nota exigida | `6.0` |

Tudo o que está em **cinza** é o que o seu programa precisa **descobrir sozinho**.

---

## 📐 As regras

### 1. Situação de cada nota
Vale para cada bimestre **e** para a média final do ano.

| Situação | Faixa de notas | Em termos de lógica |
|----------|----------------|---------------------|
| **PÉSSIMO** | de 0 até **menos** de 4 | `nota < 4` |
| **RUIM** | de 4 até **menos** de 6 | `nota >= 4 && nota < 6` |
| **BOM** | de 6 até **menos** de 8 | `nota >= 6 && nota < 8` |
| **EXCELENTE** | de 8 até 10 | `nota >= 8` |

**Atenção às fronteiras!** As faixas se encostam, então a regra é: **o limite de baixo pertence à faixa de cima**.
- `4.0` → **RUIM** (e não PÉSSIMO)
- `6.0` → **BOM**
- `8.0` → **EXCELENTE**
- `5.99` → **RUIM**

### 2. Média final
Soma das 4 notas dividida por 4.

### 3. Situação do ano
Use a **mesma tabela de situações** do item 1, mas aplicada à **média final**.
> Classifique usando a média **sem arredondar**. O arredondamento é só para exibir.

### 4. Porcentagem de aproveitamento
Quanto da nota máxima (10) o aluno alcançou, em porcentagem.
Exemplo: média `5.0` de `10` → `50%`.

> 🔎 **Observe a tabela:** a média aparece como `6,9`, mas o aproveitamento aparece como `69,25%`. Se fosse calculado a partir de `6,9`, daria `69%`. O que isso te diz sobre **qual valor** você deve usar na conta?

### 5. Aprovação
O aluno é **aprovado** quando a **média final for maior ou igual à nota exigida** (`6.0`).
Repare que no exemplo o aluno foi aprovado mesmo tendo tirado nota RUIM em dois bimestres. O que vale é a **média**.

### 6. Mensagem final
A mensagem fica a **critério de vocês**, mas precisa seguir as regras:

- ✅ Precisa **condizer com o resultado**: uma mensagem para quem foi **aprovado** e **outra** para quem foi **reprovado** (não dá para parabenizar quem reprovou!).
- ✅ Precisa citar a **situação do ano**, a **porcentagem de aproveitamento** e a **média final**.
- ✅ **Destaques:** se o aluno teve **pelo menos uma** nota de nível **EXCELENTE** em algum bimestre, **acrescente** à mensagem um trecho destacando **em quantos bimestres** isso aconteceu. Se não teve nenhuma, esse trecho **não aparece**.
- ✅ A mensagem deve ser montada com **concatenação** (o ponto `.`) juntando texto e variáveis, e não escrita pronta.
- ✅ Ela é exibida com `echo`.

**Mensagem do exemplo (aprovado, com destaque):**

> Parabéns, você foi aprovado neste ano letivo situado em um nível BOM, com uma porcentagem de aproveitamento de 69,25% e uma média final de 6,9. Destaques: no ano letivo que findou, o aluno obteve em 1 unidade(s) uma situação de nível EXCELENTE. Muito bem!!!

Use sua criatividade no texto da mensagem de reprovação. 😄

---

## 🖥️ O que o programa deve mostrar

Com `echo`, exiba **todas** as informações em cinza da tabela e a mensagem final. O layout é livre, mas todas as informações precisam aparecer, bem identificadas. Por exemplo:

```
===== BOLETIM =====
1º Bimestre: 5,6 - RUIM
2º Bimestre: 7,8 - BOM
3º Bimestre: 5,0 - RUIM
4º Bimestre: 9,3 - EXCELENTE
Nota exigida por bimestre: 6,0
Média final do aluno: 6,9
Situação do ano: BOM
Porcentagem de aproveitamento: 69,25%

Mensagem final:
Parabéns, você foi aprovado neste ano letivo situado em um nível BOM, ...
```

> Se o seu programa mostrar `6.9` com **ponto** em vez de `6,9`, tudo bem! Trocar por vírgula é um desafio extra (Nível 2).
> O PHP exibe `5.0` como `5`, o que também é aceitável.

---

## 🛠️ Ferramentas novas que você vai precisar

Ainda não vimos estas, mas a dica está aqui:

**`round()`:** arredonda um número.
```php
echo round(6.925, 1);   // 6.9   (1 casa decimal)
echo round(69.25, 2);   // 69.25 (2 casas decimais)
```

**Concatenação:** você já usa o ponto `.` para juntar textos e variáveis:
```php
echo "Olá, " . $nome . "!" . PHP_EOL;
```

**`PHP_EOL`:** quebra de linha, para organizar a saída.

---

## ✅ Teste o seu programa

Rode seu código com estes conjuntos de notas e confira. **Troque só os valores das variáveis no topo do arquivo**, sem mexer na lógica.

| # | Notas | Média | Situação do ano | Aproveitamento | Resultado | Nº de EXCELENTES | Situação dos bimestres |
|---|-------|-------|-----------------|----------------|-----------|------------------|------------------------|
| 1 | 5.6 · 7.8 · 5.0 · 9.3 | 6,9 | BOM | 69,25% | Aprovado | 1 | RUIM, BOM, RUIM, EXCELENTE |
| 2 | 3.0 · 4.0 · 5.0 · 2.0 | 3,5 | PÉSSIMO | 35% | Reprovado | 0 | PÉSSIMO, RUIM, RUIM, PÉSSIMO |
| 3 | 10 · 9 · 8.5 · 8 | 8,9 | EXCELENTE | 88,75% | Aprovado | 4 | todas EXCELENTE |
| 4 | 6 · 6 · 6 · 6 | 6 | BOM | 60% | Aprovado | 0 | todas BOM |
| 5 | 7 · 7 · 4 · 5 | 5,8 | RUIM | 57,5% | **Reprovado** | 0 | BOM, BOM, RUIM, RUIM |
| 6 | 0 · 0 · 0 · 0 | 0 | PÉSSIMO | 0% | Reprovado | 0 | todas PÉSSIMO |
| 7 | 10 · 10 · 10 · 10 | 10 | EXCELENTE | 100% | Aprovado | 4 | todas EXCELENTE |
| 8 | 7.96 · 8 · 8 · 8 | 8,0 (exibida) | **BOM** | 79,9% | Aprovado | 3 | BOM, EXCELENTE, EXCELENTE, EXCELENTE |

Os casos **4**, **5** e **8** são os mais traiçoeiros:
- **4:** testa as fronteiras (`6.0` é BOM e aprova).
- **5:** bimestres bons, mas média insuficiente, então reprova.
- **8:** a média exata é `7.99`: aparece como `8,0` na tela, mas **a situação do ano é BOM**, porque a classificação usa a média sem arredondar.

---

## 💡 Dicas (sem entregar a resposta)

1. **Organize antes de programar.** Em um papel, liste: o que eu recebo? O que preciso calcular? Em que ordem?
2. **Uma variável para cada coisa.** Notas em `$nota1`, `$nota2`..., situações em `$situacao1`, `$situacao2`..., e assim por diante. Nomes claros!
3. **A ordem dos `elseif` importa.** Se você começar testando `nota >= 4`, uma nota 9 cai aí e nunca chega ao EXCELENTE. Comece pela faixa mais alta (ou pela mais baixa), mas seja consistente. Você pode resolver de dois jeitos: combinando condições com `&&` ou pensando bem na ordem dos `elseif`. Qual deixa o código mais limpo?
4. **A média precisa de parênteses.** `$a + $b / 2` não é o mesmo que `($a + $b) / 2`. Lembra da precedência dos operadores?
5. **Contar notas EXCELENTES:** crie uma variável que começa em `0` e, a cada situação EXCELENTE encontrada, aumente 1 nela. Cuidado: ela precisa ser criada **antes** de ser usada e **fora** dos `if`.
6. **Arredonde só para exibir.** Guarde a média exata em uma variável e crie outra, arredondada, para mostrar. Calcule situação e aproveitamento com a **exata**.
7. **Mensagem em partes:** exiba a primeira parte dentro de um `if/else` (aprovado ou reprovado) e, depois, um outro `if` que decide se os Destaques aparecem.
8. **Concatenação:** o operador é o ponto `.`. Quando misturar conta com texto, use **parênteses** na conta: `"Dobro: " . ($n * 2)`.
9. **Não confie no olho:** se algo estiver estranho, use `var_dump()` na variável para ver o valor e o tipo.

### Armadilhas comuns
- ❌ Usar `=` onde precisa de `==` ou `===`.
- ❌ Arredondar a média antes de classificar ou de calcular o aproveitamento.
- ❌ Usar `+` para juntar texto (em PHP o `+` só soma).
- ❌ Esquecer a fronteira: `4.0`, `6.0` e `8.0` caem em qual faixa?
- ❌ Mostrar "Destaques" mesmo quando não houve nota EXCELENTE.
- ❌ Esquecer de zerar o contador antes de começar a contar.
- ❌ Esquecer o `;` ou o `}` de algum bloco (o PHP vai avisar a linha do erro, aprenda a ler!).

---

## 🧗 Níveis (escolha até onde quer ir)

### 🥉 Nível 1 — Funciona
Resolve o exemplo da tabela com os dados fixos nas variáveis. Todos os resultados corretos, mensagem condizente, passando nos casos de teste.

### 🥈 Nível 2 — Capricho
Tudo do Nível 1, mais:
- Números exibidos com **vírgula** no lugar do ponto (pesquise `number_format()` ou `str_replace()`)
- Ler as **notas pelo teclado** com `readline()` (lembre: ela devolve `string`, então precisa converter)
- **Validar** as notas: se alguma for menor que 0 ou maior que 10, exibir "Nota inválida" e **não** calcular nada (use `||`)

### 🥇 Nível 3 — Profissional (bônus)
Tudo do Nível 2, mais **pelo menos dois** destes:
- Ler o **nome do aluno** e usá-lo na mensagem final
- Uma mensagem **especial** para quem tirou EXCELENTE em **todos** os bimestres (use `&&`)
- Exibir também **quantos bimestres** estiveram abaixo da nota exigida

---

## 📤 Como entregar

1. Crie o arquivo `boletim.php` na pasta `desafios/desafio-01-boletim/` do **seu repositório**.
2. Faça **commits ao longo do caminho**, não só no final. Exemplo de sequência:
   ```bash
   git commit -m "feat: dados de entrada e situação dos bimestres"
   git commit -m "feat: média, situação do ano e aproveitamento"
   git commit -m "feat: mensagem final com destaques"
   ```
3. `git push` e envie o link do repositório para o professor.

## ✔️ Checklist antes de entregar

- [ ] O programa roda com `php boletim.php` sem erros nem avisos
- [ ] Os 8 casos de teste dão o resultado esperado
- [ ] A média **não** é arredondada antes de classificar nem de calcular o aproveitamento
- [ ] A mensagem muda quando o aluno é reprovado
- [ ] O trecho de **Destaques** só aparece quando há nota EXCELENTE
- [ ] Mensagem montada com **concatenação** e exibida com `echo`
- [ ] Todas as informações da tabela aparecem na saída
- [ ] Código **indentado**, com **nomes claros** e comentários onde ajuda
- [ ] Pelo menos **3 commits**

---

## 🤔 Para pensar depois de terminar

Anote as respostas, elas vão ser úteis quando voltarmos às aulas:

1. Quantas vezes você escreveu o mesmo `if / elseif / else` de classificação? Como seria se fossem **10 bimestres**?
2. Se a escola mudasse a nota exigida para `7.0`, quantas linhas você precisaria alterar?
3. Você sentiu que o código ficou repetitivo ou difícil de manter? Em que pontos?

**Bom desafio! Quebrem a cabeça, errem, testem, errem de novo, e acertem. É assim que se aprende a programar. 🚀**
