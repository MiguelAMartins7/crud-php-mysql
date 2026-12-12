# Sistema CRUD — PHP e MySQL

Projeto acadêmico do curso Técnico em Desenvolvimento de Sistemas, desenvolvido por Miguel Alexandre Martins Valle, com melhorias de validação e documentação realizadas com auxílio de IA. Demonstra operações de cadastro, consulta, atualização e exclusão de registros em uma aplicação web local.

## Funcionalidades

- Cadastro de registros com validação de campos e hash de senhas.
- Pesquisa por nome e consulta de registros por código.
- Alteração e exclusão de registros.
- Bloqueio de e-mails duplicados no PHP e no MySQL (restrição `UNIQUE`).
- Avisos de e-mail duplicado e data inválida no próprio formulário, com JavaScript e validação no servidor.
- Consultas parametrizadas com PDO.

## Tecnologias

PHP 8.x · MySQL · PDO · JavaScript · HTML · CSS · Git · XAMPP

## Demonstração

Captura do menu principal no ambiente local de teste e imagens das interfaces de cadastro e pesquisa renderizadas a partir do código, sem dados pessoais.

![Menu principal](https://github.com/user-attachments/assets/d8c7a429-e129-4747-b2d1-7d77321996d5)

![Cadastro](https://github.com/user-attachments/assets/5105015e-548f-4833-b4a2-84d172625b0f)

![Pesquisa](https://github.com/user-attachments/assets/d9c3eac2-1910-4b95-8c2d-be6469c5e0d8)

## Execução local

1. Instale PHP 8.x com as extensões `pdo_mysql` e `mbstring`, além de um servidor MySQL. O XAMPP também pode fornecer o PHP.
2. Em um ambiente de demonstração limpo, execute `banco.sql` no MySQL Workbench ou phpMyAdmin. O script cria `dbteste.tbteste` com e-mail único. Não o use para substituir tabelas com dados reais.
3. Abra um terminal Git Bash na raiz do projeto. Com PHP disponível no PATH, execute os comandos abaixo (ajuste usuário, banco e porta conforme seu ambiente). Digite a senha apenas quando solicitada:

```bash
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=dbteste
export DB_USER=root
read -r -s -p 'Senha do MySQL: ' DB_PASSWORD; echo
export DB_PASSWORD
php -S 127.0.0.1:8080
```

4. Acesse `http://127.0.0.1:8080/index.html`. No Windows, se `php` não estiver no PATH, use o executável `php.exe` da instalação local do XAMPP. Não inicie um segundo MySQL caso já exista um servidor na porta 3306.
5. Use exclusivamente dados fictícios. Para encerrar o servidor local, pressione Ctrl+C.

A conexão usa variáveis de ambiente; nenhuma senha real deve ser colocada no código ou enviada ao GitHub. Para uso com Apache, configure as mesmas variáveis no ambiente do servidor.

## Estrutura

| Arquivo | Responsabilidade |
| --- | --- |
| `index.html` | Menu principal |
| `crud_cada.html`, `crud_pesq.html`, `crud_alter.php`, `crud_excl.php` | Formulários |
| `cada.php`, `pesq.php`, `alter.php`, `excl.php` | Operações CRUD |
| `validacao.php`, `validacao-email.js` | Validação no servidor e na interface |
| `conexao.php`, `banco.sql` | Conexão e esquema do banco |
| `formata.css` | Estilos |

## Validação funcional

Testes manuais confirmados pelo autor em 12/12/2026, em ambiente local com um banco de teste separado:

- [x] Cadastro de registros
- [x] Pesquisa por nome
- [x] Consulta por código
- [x] Alteração de registros
- [x] Exclusão de registros
- [x] Pesquisa após exclusão
- [x] Rejeição de e-mail repetido
- [x] Aviso de e-mail duplicado no formulário
- [x] Aviso de data inválida no formulário

Verificação adicional da cópia de publicação: análise de sintaxe PHP e JavaScript. Os testes manuais não equivalem a uma auditoria de segurança nem a testes automatizados de integração.

## Escopo

Demonstração educacional para execução local. Não possui autenticação administrativa ou proteção CSRF completa; não deve ser exposta à internet como serviço de produção. A cópia de portfólio não contém o banco de dados, dados de usuários nem o histórico do repositório de estudos.
