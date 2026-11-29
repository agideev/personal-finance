# Personal Finance

Sistema de gestão financeira pessoal desenvolvido para permitir o controle de receitas, despesas e categorias de forma simples, organizada e segura.

**Versão:** `v1.0.0`

---

## 📸 Preview

![Dashboard](docs/images/dashboard.png)

---

## 📖 Sobre o projeto

O **Personal Finance** é uma aplicação web para gerenciamento de finanças pessoais.

O sistema permite que o usuário registre suas receitas e despesas, organize seus lançamentos por categorias e acompanhe sua situação financeira através de um dashboard.

O projeto foi desenvolvido com foco em:

* Organização financeira
* Segurança
* Simplicidade de uso
* Arquitetura organizada
* Boas práticas de desenvolvimento

---

## Funcionalidades

### 🔐 Autenticação

* Cadastro de usuário
* Login
* Logout
* Proteção de rotas
* Gerenciamento de sessão
* Alteração de senha
* Edição de perfil

### Receitas

* Criar receita
* Listar receitas
* Editar receita
* Excluir receita
* Associar receita a uma categoria
* Registrar data e descrição

### Despesas

* Criar despesa
* Listar despesas
* Editar despesa
* Excluir despesa
* Associar despesa a uma categoria
* Registrar data e descrição

### 📂 Categorias

* Criar categorias
* Listar categorias
* Editar categorias
* Excluir categorias
* Separação entre categorias de receitas e despesas

### 📊 Dashboard

* Total de saldo das receitas
* Total de saldo das despesas
* Saldo atual
* Resumo financeiro
* Informações da evolução Mensal organizadas por período (grafico)

---

## 🛠️ Tecnologias

### Backend

* PHP
* MySQL

### Frontend

* HTML5
* CSS3
* Tailwind CSS
* JavaScript
* Ionicons

### Arquitetura

* MVC
* Sistema de rotas
* Controllers
* Models
* Middleware
* Sistema de autenticação
* Proteção CSRF

---

## 📋 Requisitos

Antes de executar o projeto, certifique-se de possuir:

* PHP `8.x` ou superior
* MySQL `8.x` ou compatível
* Apache
* XAMPP/Laragon ou ambiente equivalente
* Navegador moderno (Chrome)

---

## 🚀 Instalação

### 1. Clone o repositório

Clone o projeto diretamente dentro da pasta de hospedagem do seu ambiente local (ex: `htdocs` no XAMPP ou `www` no Laragon):

```bash
git clone https://github.com/agiabudomz/personal-finance.git
```

### 2. Entre no diretório

```bash
cd personal-finance
```

### 3. Configure as variáveis de ambiente

Crie o arquivo de configuração `.env` na raiz do projeto com as credenciais da sua aplicação e do banco de dados:

```env
# Application Setup
APP_NAME="Personal Finance"
APP_URL=http://localhost/personal-finance/
APP_DEV=yes # ou "no" para desativar o modo de desenvolvimento

# Database Credentials
DB_HOST=localhost
DB_DATABASE=db_personalfinance
DB_USERNAME=root
DB_PASSWORD=""
```

### 4. Inicie o servidor

Abra o seu painel de controle (XAMPP / Laragon) e inicie os serviços:

* **Apache**
* **MySQL**

### 5. Execute a instalação do banco de dados

Antes de acessar a aplicação principal, acesse a rota de setup no seu navegador para criar automaticamente o banco de dados e as tabelas necessárias:

```text
http://localhost/personal-finance/setup
```

Após a conclusão da execução da rota de setup, você já pode acessar a aplicação normalmente pelo navegador.

---

## 📁 Estrutura do projeto

```text
personal-finance/
│
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Middleware/
│   └── ...
│
├── assets/
├── docs/
├── node_modules/
├── routes/
├── storage/
├── vendor/
│
├── .env (Crie e configure)
├── .env.exemple
├── .htaccess
├── composer.json
├── composer.lock
├── index.php
├── package-lock.json
├── package.json
└── README.md
```

> A estrutura acima deve ser ajustada para refletir exatamente os diretórios existentes no projeto.

---

## 🔒 Segurança

O projeto possui mecanismos de segurança para proteger os dados dos usuários e o acesso à aplicação.

Entre eles:

* Autenticação de usuários
* Proteção de rotas
* Middleware de autenticação
* Proteção contra CSRF
* Sanitização e validação de dados
* Controle de sessão
* Senhas armazenadas de forma segura
* Proteção de áreas restritas

---

## 🧪 Status do projeto

**Concluído — v1.0.0**

A versão `1.0.0` representa a primeira versão estável do Personal Finance, contendo as principais funcionalidades necessárias para gerenciamento financeiro pessoal.

---

## 🗺️ Próximas versões

Possíveis melhorias futuras:

### v1.1.0

* Melhorias na interface
* Filtros avançados
* Melhor visualização dos gráficos
* Melhorias de performance

### v2.0.0

* Relatórios financeiros
* Exportação para PDF/Excel
* Notificações
* Metas financeiras
* Integração com outros serviços

> Funcionalidades futuras podem ser alteradas conforme a evolução do projeto.

---

## 📌 Versionamento


O projeto utiliza versionamento semântico.

```text
version: 0.1.0
```

* **1** → versão principal
* **0** → novas funcionalidades
* **0** → correções

---

## 👨‍💻 Autor

Desenvolvido por **agi developer**.

---

## 📄 Licença

Este projeto está disponível sob a licença definida neste repositório.
