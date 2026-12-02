# SIGECH

<p align="center">
  <strong>Sistema de Gerenciamento de Chaves</strong><br>
  Uma solução web para tornar o controle de chaves escolares mais organizado, seguro e rastreável.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/status-em%20desenvolvimento-237A57?style=for-the-badge" alt="Status: em desenvolvimento">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/MySQL-database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

---

## Sobre o projeto

O **SIGECH** é um sistema web desenvolvido para modernizar o processo de gerenciamento de chaves dos ambientes escolares do SESI. A proposta é substituir controles manuais por registros digitais, centralizados e de fácil consulta.

Com o sistema, a instituição poderá acompanhar a disponibilidade das chaves, identificar os responsáveis por cada retirada e manter o histórico das movimentações.

> **Objetivo:** simplificar a rotina de controle de chaves, reduzir falhas nos registros e aumentar a rastreabilidade das movimentações.

## Funcionalidades

O projeto está sendo desenvolvido de forma incremental. A primeira versão (MVP) contempla as funcionalidades essenciais:

### Funcionário
- Acesso ao sistema por meio de login individual.
- Consulta das chaves cadastradas e de sua disponibilidade.
- Registro de retirada e devolução de chaves.
- Consulta do próprio histórico de movimentações.

### Gestor
- Gerenciamento de usuários e seus níveis de acesso.
- Cadastro e gerenciamento de chaves.
- Cadastro e gerenciamento de ambientes.
- Consulta geral das movimentações.
- Acompanhamento da situação das chaves.

## Perfis de acesso

| Perfil | Permissões principais |
|---|---|
| **Funcionario** | Consultar chaves, realizar retiradas e devoluções e visualizar seu histórico. |
| **Gestor** | Administrar usuários, chaves e ambientes, além de acompanhar todas as movimentações. |

O acesso às funcionalidades é organizado de acordo com o perfil e a situação cadastral do usuário.

## Tecnologias

| Tecnologia | Utilização |
|---|---|
| **PHP 8.3+** | Linguagem principal do Back-end |
| **Laravel 13** | Framework para estruturação da aplicação |
| **MySQL** | Banco de dados relacional |
| **HTML5** | Estrutura das páginas |
| **CSS3** | Estilização e responsividade |
| **JavaScript** | Interatividade das interfaces |
| **Vite** | Ferramenta de build dos recursos Front-end |

## Organização do desenvolvimento

O SIGECH está sendo construído em etapas:

1. **Levantamento de requisitos:** identificação das necessidades e definição das funcionalidades.
2. **Modelagem de dados:** planejamento das entidades e dos relacionamentos do banco de dados.
3. **Prototipação e interface:** criação das telas e definição da experiência de uso.
4. **Desenvolvimento:** implementação das funcionalidades de Front-end e Back-end.
5. **Integração e testes:** validação dos fluxos de acesso e das movimentações.
6. **Aprimoramento:** correções e melhorias a partir dos testes e das validações.

## Como executar o projeto

### Pré-requisitos

Antes de começar, tenha instalado:

- PHP 8.3 ou superior;
- Composer;
- Node.js e npm;
- MySQL;
- Git.

### 1. Clone o repositório

```bash
git clone https://github.com/daviLucca-dev/PROJETO_Sigech.git
cd PROJETO_Sigech
```

### 2. Instale as dependências do PHP

```bash
composer install
```

### 3. Configure o ambiente

Crie o arquivo `.env` a partir do exemplo:

```bash
cp .env.example .env
php artisan key:generate
```

No Windows, se o comando `cp` não estiver disponível, copie manualmente o arquivo `.env.example` e renomeie a cópia para `.env`.

Configure no arquivo `.env` as credenciais e o nome do banco de dados MySQL que será utilizado.

### 4. Prepare o banco de dados

Crie o banco de dados no MySQL e execute as migrations:

```bash
php artisan migrate
```

### 5. Instale as dependências do Front-end

```bash
npm install
```

### 6. Inicie a aplicação

Em um terminal, execute:

```bash
php artisan serve
```

Em outro terminal, inicie o Vite:

```bash
npm run dev
```

A aplicação ficará disponível no endereço informado pelo Artisan, normalmente:

```
http://127.0.0.1:8000
```

## Estrutura geral do Laravel

O projeto segue a organização padrão de uma aplicação Laravel. Entre os diretórios principais:

- `app/` — lógica da aplicação, controladores e modelos;
- `database/` — migrations, seeders e factories;
- `public/` — arquivos públicos;
- `resources/` — views e recursos de interface;
- `routes/` — definição das rotas;
- `tests/` — testes automatizados.

## Segurança e integridade

Alguns cuidados importantes para a aplicação:

- Senhas devem ser armazenadas com hash, nunca em texto puro.
- Rotas e funcionalidades devem respeitar os níveis de acesso.
- Usuários inativos não devem conseguir acessar o sistema.
- As operações de retirada e devolução devem manter registros consistentes.
- Backups periódicos devem ser realizados para reduzir o risco de perda de dados.

## Status

**Em desenvolvimento.** O SIGECH está sendo implementado gradualmente, com foco inicial no MVP e nas operações essenciais de gerenciamento de chaves.

## Repositório

Acompanhe o desenvolvimento e a evolução do projeto:

**[daviLucca-dev/PROJETO_Sigech](https://github.com/daviLucca-dev/PROJETO_Sigech)**

---

<p align="center">
  Desenvolvido como projeto de desenvolvimento de sistemas para aplicação no contexto escolar.
</p>
