# Projeto PHP Refatorado — Portfólio Pessoal

## 📌 Sobre o projeto

Este projeto consiste em um portfólio pessoal desenvolvido em PHP com arquitetura refatorada e modularizada.

O sistema possui área pública e painel administrativo autenticado, permitindo gerenciamento completo de projetos através de operações CRUD, filtros, busca e controle de status.

O projeto foi desenvolvido para a disciplina de Desenvolvimento Web II (DWII), aplicando conceitos de:

* PHP modular
* PDO
* Sessões
* Autenticação
* CRUD
* Soft delete
* Logs de auditoria
* Refatoração de código
* Organização em includes

---

# ✨ Funcionalidades

## Área pública

* Página inicial estilizada
* Página sobre
* Página de contato
* Catálogo de tecnologias
* Listagem de projetos publicados
* Navegação padronizada
* Layout responsivo simples

## Painel administrativo

* Login com autenticação
* Cadastro de projetos
* Edição de projetos
* Arquivamento de projetos (soft delete)
* Desarquivamento de projetos
* Filtro por status
* Busca por nome
* Registro de logs das ações realizadas
* Controle de sessão

---

# 🛠️ Tecnologias utilizadas

* PHP
* MariaDB
* PDO
* HTML5
* CSS3
* Sessions
* Git/GitHub

---

# 📁 Estrutura do projeto

```text
02_projetoPHP-02_refatorado/
│
├── 404.php
├── index.php
├── sobre.php
├── projetos.php
├── detalheP.php
├── contato.php
├── obrigado.php
├── catalogo.php
├── detalheC.php
├── login.php
├── logout.php
├── painel.php
├── admin.php
├── logs.php
│
├── includes/
│   ├── auth.php
│   ├── cabecalho.php
│   ├── conexao.php
│   ├── nav.php
│   ├── rodape.php
│   ├── estilo.css
│   └── imgs/
│
├── sql/
│   └── setup.sql
│
└── README.md
```

---

# 🔧 Funcionalidades implementadas

## ✅ CRUD completo de projetos

O sistema permite:

* criar projetos
* editar projetos
* arquivar projetos
* desarquivar projetos

Os projetos utilizam controle de status:

* rascunho
* publicado
* arquivado

---

## ✅ Soft delete

Os projetos não são removidos do banco.

Ao invés disso, o status é alterado para `arquivado`, preservando o histórico dos dados.

---

## ✅ Sistema de logs

O sistema registra automaticamente ações administrativas na tabela `logs`.

Exemplos:

* criação de projeto
* edição
* arquivamento
* desarquivamento

Cada log registra:

* ação realizada
* usuário
* id do registro
* data/hora
* detalhes da alteração

---

## ✅ Busca e filtros

O painel administrativo possui:

* filtro por status
* busca de projetos por nome

---

## ✅ Navegação dinâmica

O menu de navegação é gerado de forma condicional através do arquivo `includes/nav.php`.

Funcionalidades implementadas:

* destaque visual da página atual
* links públicos e privados
* exibição condicional baseada em sessão
* ocultação automática do painel para usuários não autenticados

### Links públicos

* Início
* Sobre
* Projetos
* Contato
* Catálogo

### Links autenticados

Quando o usuário realiza login, o sistema libera:

* Painel administrativo
* Logout

Caso não esteja autenticado, apenas o link de Login é exibido.

---

## ✅ Autenticação e sessões

O sistema utiliza sessões PHP para controle de acesso.

Arquivos principais:

* `auth.php`
* `login.php`
* `logout.php`

Recursos implementados:

* proteção de páginas administrativas
* verificação de login
* logout seguro
* controle de usuário autenticado via `$_SESSION`

---

# 🔒 Segurança aplicada

O sistema utiliza algumas práticas básicas de segurança:

* Prepared Statements com PDO
* Proteção contra SQL Injection
* Escape de saída com `htmlspecialchars()`
* Controle de sessão autenticada
* Restrição de acesso ao painel administrativo
* Soft delete ao invés de exclusão definitiva

---

# 📚 Conceitos aplicados

Durante o desenvolvimento foram aplicados conceitos de:

* CRUD
* Refatoração
* Modularização
* Sessões PHP
* Autenticação
* Banco de dados relacional
* Soft delete
* Logs de auditoria
* Filtros e busca dinâmica
* Organização MVC parcial

---

# ▶️ Como executar

## 1. Clonar o repositório

```bash
git clone https://github.com/mrtinssj/2026-DWII
```

---

## 2. Entrar na pasta

```bash
cd 02_projetoPHP-02_refatorado
```

---

## 3. Criar o banco de dados

Executar:

```bash
mariadb -u root -pdwii2026 -h 127.0.0.1 --skip-ssl < sql/setup.sql
```

---

## 4. Iniciar servidor PHP

```bash
php -S localhost:8000
```

---

## 5. Acessar no navegador

```text
http://localhost:8000
```

---

# 🔐 Acesso ao painel administrativo

## URL

```text
http://localhost:8000/login.php
```

## Credenciais de teste

```text
Login: admin
Senha: admin2026
```

---

# 👩‍💻 Autor

Joice Martins

Curso Técnico em Informática — IFPR
Disciplina: Desenvolvimento Web II
Ano: 2026
