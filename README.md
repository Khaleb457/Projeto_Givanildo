# ✅ TaskFlow (To-Do List) — Sistema de Gerenciamento de Tarefas

Este repositório contém o código-fonte, a documentação técnica e a infraestrutura containerizada do **TaskFlow (To-Do List)**, originalmente elaborado como atividade prática da disciplina de **Engenharia de Software II** e evoluído para a disciplina de **Integração e Entrega Contínua (CI/CD)** no curso de **Desenvolvimento de Software Multiplataforma** da **FATEC Araras**.

---

## 📘 Descrição Geral

O **TaskFlow** é uma aplicação web full-stack desenvolvida em **PHP 8.2 (MVC)** e **MariaDB/MySQL** para o **gerenciamento de tarefas, categorias e usuários**. O sistema permite **cadastrar, editar, concluir, excluir e acompanhar tarefas**, organizando-as por categorias personalizadas e separando automaticamente entregas **pendentes** e **atrasadas**.

Originalmente construído sob o **modelo de desenvolvimento incremental**, o projeto recebeu uma modernização completa de interface (UI/UX), **orquestração multi-contêiner com Docker Compose** (Nginx + PHP-FPM + MariaDB + phpMyAdmin) e **validação automatizada via GitHub Actions**.

---

## ⚙️ Funcionalidades Principais

- **Autenticação e Perfil:** Cadastro de usuários, login com proteção de rotas por sessão (`SecurityGuard`) e edição de dados cadastrais.
- **Gestão de Tarefas (CRUD):** Criação, edição, exclusão e conclusão de tarefas com registro de data de finalização.
- **Painel Inteligente:** Indicadores de produtividade em tempo real e separação automática entre tarefas **Pendentes** (com destaque para entregas do dia) e **Atrasadas**.
- **Gestão de Categorias (CRUD):** Criação, edição, exclusão e ranking das categorias mais utilizadas.
- **Persistência Automatizada:** Carga inicial automática do esquema relacional no banco de dados ao subir os contêineres.

---

## 🐳 Arquitetura Docker Compose

O ambiente de execução é composto por quatro serviços isolados na rede bridge `givanildo_net`:

| Serviço | Imagem / Build | Porta Host | Função |
| :--- | :--- | :---: | :--- |
| **`nginx`** | `nginx:alpine` | `8080` | Servidor web e proxy reverso FastCGI para o PHP-FPM |
| **`app`** | `Dockerfile` (`php:8.2-fpm-alpine`) | `9000` (interna) | Runtime PHP 8.2 com extensões `pdo` e `pdo_mysql` |
| **`db`** | `mariadb:10.11` | `3306` | Banco de dados relacional com carga automática de `Docs/Data/givanildo.sql` |
| **`phpmyadmin`** | `phpmyadmin:latest` | `8081` | Interface web para administração e inspeção do banco |

---

## 🚀 Como Executar com Docker

### Pré-requisitos
- [Docker](https://www.docker.com/) e **Docker Compose** instalados e em execução.

### Passo a passo

1. **Clone o repositório:**
   ```bash
   git clone <URL_DO_SEU_REPOSITORIO>
   cd Projeto_Givanildo
   ```

2. **Construa e inicie os contêineres:**
   ```bash
   docker compose up --build -d
   ```

3. **Acesse os serviços no navegador:**
   - **Aplicação (TaskFlow):** [http://localhost:8080](http://localhost:8080)
   - **phpMyAdmin:** [http://localhost:8081](http://localhost:8081)

4. **Para encerrar o ambiente:**
   ```bash
   docker compose down
   ```
   *(Utilize `docker compose down -v` caso deseje remover também o volume persistente do banco de dados.)*

### Variáveis de Ambiente (`docker-compose.yml`)

| Variável | Valor Padrão | Descrição |
| :--- | :--- | :--- |
| `DB_HOST` | `db` | Nome do serviço MariaDB na rede interna do Compose |
| `DB_NAME` | `givanildo` | Nome do banco criado automaticamente na inicialização |
| `DB_USER` | `root` | Usuário de acesso ao banco de dados |
| `DB_PASS` | `root` | Senha do banco de dados |
| `BASE_URL` | `""` | Caminho base das rotas e arquivos estáticos |

---

## 🔄 Integração Contínua (GitHub Actions)

O workflow configurado em `.github/workflows/ci.yml` é executado automaticamente a cada `push` ou `pull_request` nas branches `main` e `master`, realizando:

1. **Validação de Configuração:** Verifica a estrutura do `docker-compose.yml` (`docker compose config --quiet`).
2. **Análise Sintática (Lint):** Executa `php -l` em todos os arquivos `.php` do repositório.
3. **Build e Inicialização:** Constrói a imagem customizada e sobe toda a stack com `docker compose up --build -d`.
4. **Smoke Test HTTP:** Valida a disponibilidade e resposta `200 OK` da aplicação (`:8080`) e do phpMyAdmin (`:8081`).

---

## 🧩 Estrutura da Pasta

```bash
📁 Projeto_Givanildo/
│
├── 📁 .github/workflows/            # Pipeline de CI/CD no GitHub Actions
│   └── 📄 ci.yml                    # Validação de Compose, PHP lint e smoke test
├── 📁 docker/                       # Configurações dos serviços containerizados
│   ├── 📁 nginx/                    # Configuração do servidor web (default.conf)
│   └── 📁 php/                      # Configurações customizadas do PHP (php.ini)
├── 📁 Docs/                         # Documentação acadêmica e modelagem do projeto
│   ├── 📁 Documentação/             # Diagramas de Caso de Uso, Classes e especificações
│   └── 📁 Data/                     # Modelos conceitual, lógico, dicionário e givanildo.sql
├── 📁 config/                       # Conexão PDO com suporte a variáveis de ambiente (db.php)
├── 📁 controller/                   # Controladores MVC (Login, Logout, User, Categoria, Tarefa)
├── 📁 model/                        # Camada de acesso a dados e regras de negócio
├── 📁 public/assets/                # Arquivos estáticos (CSS moderno e scripts JS dos modais)
├── 📁 utils/                        # Controle de sessão e guarda de autenticação
├── 📁 view/                         # Interfaces do sistema (login, cadastro, painel, categorias e concluídas)
├── 📄 Dockerfile                    # Imagem customizada PHP 8.2-FPM Alpine
├── 📄 docker-compose.yml            # Orquestração dos serviços Nginx, App, MariaDB e phpMyAdmin
└── 📄 README.md                     # Documentação principal do projeto
```

---

## 💻 Tecnologias e Ferramentas Utilizadas

- **Back-end & Banco:** PHP 8.2, PDO, MariaDB 10.11 / MySQL
- **Front-end:** HTML5, CSS3, JavaScript (ES6+), Font Awesome
- **Containerização & CI/CD:** Docker, Docker Compose, Nginx Alpine, GitHub Actions
- **Desenvolvimento & Design:** Visual Studio Code, phpMyAdmin, Git, GitHub e Figma

---

## 🎨 Prototipagem & Metodologia

O desenvolvimento seguiu o **modelo incremental**, permitindo entregas validadas por etapas a partir da prototipação inicial concebida no **Figma**:

🔗 **Acesse o protótipo original no Figma:**  
[Visualizar no Figma](https://www.figma.com/design/fSt5rfHOjHZcQeda2bdrAg/Trabalho---Engenharia-de-Software?node-id=0-1&p=f&t=yzG3lg8y1RvU5yaF-0)

---

## 👩‍💻 Equipe de Desenvolvimento

- [Cauã Porciuncula](https://github.com/Khaleb457) — Desenvolvimento front-end e back-end, integração com banco de dados, modernização de interface, containerização com Docker Compose, pipeline CI/CD e documentação técnica.
- [Paola Gabriele](https://github.com/Paola403) — Desenvolvimento front-end, prototipação no Figma, modelagem e criação do banco de dados no MySQL e documentação técnica.

---

📄 *Projeto desenvolvido na FATEC Araras — Curso Superior de Tecnologia em Desenvolvimento de Software Multiplataforma.*