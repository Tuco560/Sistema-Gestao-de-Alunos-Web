# Estratégia de Continuous Deployment (CD)

## Objectivo
Definir um processo para publicar futuras versões do Sistema Web de Gestão de Alunos num servidor de produção.

## Ambiente de produção
O servidor deverá disponibilizar:
- PHP 8.2 ou superior.
- MySQL 8.
- Servidor Apache ou equivalente.
- HTTPS activo.
- Composer.

## Processo proposto
1. Desenvolver e testar alterações localmente.
2. Guardar as alterações no Git.
3. Enviar as alterações para a branch main.
4. O GitHub Actions executa os testes automatizados.
5. Verificar se o workflow terminou com sucesso.
6. Preparar uma cópia de segurança da base de dados.
7. Publicar os ficheiros no servidor de produção.
8. Configurar as credenciais da base de dados no ambiente de produção.
9. Confirmar o funcionamento do sistema.

## Segurança
- Não publicar palavras-passe ou credenciais no GitHub.
- Utilizar HTTPS.
- Fazer cópias de segurança.
- Restringir o acesso aos ficheiros de configuração.
- Verificar os testes antes de cada publicação.

## Estado actual
A integração contínua (CI) está configurada através do GitHub Actions.

A publicação automática (CD) ainda não está implementada. Este documento apresenta a estratégia proposta para uma futura implantação.
