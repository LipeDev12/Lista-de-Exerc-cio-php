# Lista 1 - Conceitos Básicos de PHP

Este repositório contém as soluções da **Lista 1 de Exercícios** da disciplina de **Programação Back-end**, ministrada no curso **Técnico em Desenvolvimento de Sistemas** da **Escola SENAI "A. Jacob Lafer"**.

---

## 📌 Informações Gerais

- **Curso:** Técnico em Desenvolvimento de Sistemas
- **Componente Curricular:** Programação Back-end
- **Professores:** Ignacio / Denis
- **Linguagem:** PHP

---

## 🚀 Resumo dos Exercícios

### 1. Cálculo de Compra com Desconto
- **Objetivo:** Calcular o valor total de uma compra com base no preço unitário e quantidade comprada.
- **Lógica:** Caso o valor total seja maior ou igual a R$ 200,00, é aplicado um desconto de 10%.
- **Conceitos Aplicados:** Variáveis, operadores aritméticos e estrutura condicional `if/else`.

### 2. Validação de Aprovação Escolar
- **Objetivo:** Verificar a situação acadêmica de um aluno (Aprovado ou Reprovado).
- **Lógica:** O aluno é aprovado se tiver média final maior ou igual a 6.0 **E** quantidade de faltas menor ou igual a 15.
- **Conceitos Aplicados:** Operadores lógicos (`&&`), operadores de comparação e estrutura condicional.

### 3. Gerador de Tabuada
- **Objetivo:** Exibir a tabuada de 1 a 10 para um número previamente definido em variável.
- **Lógica:** Percorrer de 1 a 10 exibindo a operação no formato `"N x i = Resultado"`.
- **Conceitos Aplicados:** Estrutura de repetição `for`, interpolação de strings e concatenação.

### 4. Análise de Array de Notas
- **Objetivo:** Processar o desempenho de uma turma a partir de um conjunto de notas.
- **Lógica:** Percorrer um vetor (array) com 5 notas para calcular a média geral da turma, identificando a maior e a menor nota.
- **Conceitos Aplicados:** Vetores (arrays), laço de repetição `foreach`, acumuladores e funções/lógica de min/max.

### 5. Calculadora e Classificação de IMC
- **Objetivo:** Calcular o Índice de Massa Corporal (IMC) e determinar a categoria correspondente.
- **Lógica:**
  1. Criação da função `calcularIMC($peso, $altura)` que retorna o IMC (`peso / altura²`).
  2. No fluxo principal, chamada da função com valores de teste e classificação do resultado (*Abaixo do peso*, *Peso normal*, *Sobrepeso* ou *Obesidade*).
- **Conceitos Aplicados:** Funções customizadas, passagem de parâmetros, retorno de valor e estruturas condicionais encadeadas.

---

## 💡 Dica de Padronização (VS Code)

Para manter o código limpo e com identação automática utilizando a extensão **PHP Intelephense**:
1. Instale a extensão **PHP Intelephense** no VS Code.
2. Defina-a como o formatador padrão (`Ctrl + Shift + P` -> *Format Document With...* -> *Configure Default Formatter* -> *PHP Intelephense*).
3. Utilize o atalho **`Shift + Alt + F`** para formatar o código automaticamente.
