# Documentação dos Testes

## Objectivo
Verificar componentes de validação e a estrutura das principais funcionalidades do sistema.

## Testes unitários
Localização: tests/Unit/ValidacaoTest.php

Verificações:
1. Nome válido.
2. Nome inválido.
3. Email válido.
4. Código de aluno válido.
5. Senha válida.

## Testes funcionais estruturais
Localização: tests/Functional/

Ficheiros:
- CadastroTest.php
- LoginTest.php
- PesquisaTest.php
- EdicaoTest.php
- EliminacaoTest.php

Cada ficheiro contém cinco verificações da implementação correspondente.

## Resultado local
- Total: 30 testes.
- Assertions: 34.
- Resultado: 30 aprovados.

## Execução
Executar:

composer test

## Limitação
Os testes funcionais actuais verificam a presença de elementos específicos nos ficheiros PHP. Não simulam utilizadores num navegador nem executam operações reais contra a base de dados MySQL.

Testes de integração e testes end-to-end poderão ser acrescentados numa fase futura.
