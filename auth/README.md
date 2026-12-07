# Elekeeper Solar — Autenticação

## Funcionalidades

- Cadastro de usuários com PHP e MySQL.
- Armazenamento seguro de senhas por hash.
- Login com validação de credenciais.
- Sessões de usuários.
- Logout.
- Proteção do dashboard.
- Proteção da API Node.js.

## Requisitos

- PHP com PDO MySQL.
- MySQL.
- Node.js e npm.

## Configuração do banco de dados

Execute:

```bash
mysql -u root -p < auth/sql/database.sql
```

No MySQL, crie um usuário exclusivo para a aplicação, escolhendo sua própria senha:

```sql
CREATE USER 'elekeeper_app'@'localhost'
IDENTIFIED BY 'SUA_SENHA_FORTE';

GRANT SELECT, INSERT, UPDATE, DELETE
ON elekeeper_solar.*
TO 'elekeeper_app'@'localhost';
```

Copie o arquivo de configuração:

```bash
cp auth/config/database.example.php auth/config/database.local.php
```

Preencha a senha escolhida no arquivo local.

## Executando o projeto

Execute os comandos em três terminais separados, partindo da raiz do projeto.

### Terminal 1 — Backend

```bash
cd backend
npm install
npm run dev
```

Configure previamente o `.env` conforme o `.env.example` do backend.

### Terminal 2 — Autenticação

```bash
php -S localhost:8000 -t auth/public
```

### Terminal 3 — Frontend

```bash
cd frontend
php -S localhost:5500 router.php
```

## Acesso

http://localhost:5500/login.html

## Testes

- Criar uma conta.
- Tentar entrar com uma senha incorreta.
- Entrar com as credenciais corretas.
- Conferir os dados de energia.
- Realizar logout.
- Verificar o bloqueio do dashboard e da API sem autenticação.

## Observações

Esta branch é destinada aos testes de integração da autenticação em ambiente local. Não compartilhar arquivos de configuração contendo senhas ou tokens.