# Sistema Web de Gestão de Alunos

Sistema web desenvolvido para facilitar a gestão de alunos, cursos e turmas.

## Tecnologias utilizadas
- PHP 8.2
- MySQL 8
- HTML5
- CSS3
- JavaScript
- PDO
- Composer
- PHPUnit 11
- Git e GitHub

## Funcionalidades
- Cadastro de alunos.
- Autenticação e login.
- Listagem de alunos.
- Pesquisa por nome ou código.
- Edição de alunos.
- Eliminação de alunos.
- Proteção de páginas por sessão.
- Proteção de consultas SQL com PDO.

## Requisitos
- Windows ou Linux.
- PHP 8.2 ou superior.
- MySQL 8.
- Composer.
- Apache (XAMPP recomendado).

## Instalação
1. Clonar o repositório.
2. Colocar o projecto na pasta do servidor web.
3. Criar a base de dados MySQL chamada Aluno.
4. Criar/importar as tabelas Cursos, Turmas e Alunos.
5. Configurar a ligação em app/Config/database.php.
6. Instalar as dependências:

```bash
composer install
```

7. Abrir o sistema no navegador.

## Executar os testes

```bash
composer test
```

## Integração contínua
O GitHub Actions executa automaticamente os testes PHPUnit quando existem alterações na branch main ou pull requests para essa branch.

## Testes
O projecto possui 5 testes unitários e 25 verificações estruturais das funcionalidades.

Nota: os testes funcionais actuais verificam a implementação dos ficheiros PHP. Não representam testes reais de integração com MySQL ou de navegação num navegador.

## Documentação
Consultar a pasta docs.

## Autor
Dikizeko Tuco

## Licença
Projecto académico.
