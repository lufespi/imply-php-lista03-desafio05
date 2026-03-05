# Lista de Desafios 03 - 8ª edição

## 📌 Desafio 01 – Sistema de Gestão de Estoque e Pedidos (PHP OOP)

Este projeto foi desenvolvido como parte da **Lista de Desafios – Semana 3 (8ª edição – Programa de Desenvolvimento de Novos Talentos – IMPLY)**.

O objetivo é criar um sistema completo de gestão de produtos, categorias, pedidos e movimentações de estoque utilizando **PHP orientado a objetos**, aplicando princípios de **Clean Architecture** e **Domain-Driven Design (DDD)**, com banco de dados **PostgreSQL** containerizado via **Docker**.

---

## 🎯 Objetivo

- Implementar uma API RESTful completa em PHP puro (sem frameworks)
- Aplicar princípios de Clean Architecture e DDD
- Criar sistema de migrations customizado para gerenciamento do banco de dados
- Implementar CRUD completo para múltiplos módulos (Categorias, Produtos, Pedidos, Movimentações)
- Utilizar PostgreSQL com tipos customizados (ENUMs)
- Containerizar aplicação com Docker e Docker Compose
- Desenvolver front-end para consumo da API
- Implementar controle de estoque com movimentações rastreáveis

---

## ⚙️ Requisitos Técnicos

- PHP 8.5+
- PostgreSQL 16
- Docker e Docker Compose
- Apache 2.4
- Arquitetura em camadas (Domain, Application, Infrastructure, Presentation)
- Sistema de migrations customizado
- Query Builder personalizado
- Roteamento dinâmico sem dependências externas

---

## 🗂 Estrutura do Projeto

```
api/
├── backend/
│   ├── public/
│   │   ├── .htaccess           → Configuração de rewrite do Apache
│   │   ├── index.php           → Ponto de entrada da API
│   │   └── frontend/           → Arquivos frontend (montado via volume)
│   └── src/
│       ├── autoload.php        → Autoloader PSR-4 customizado
│       ├── App/
│       │   ├── Category/       → Módulo de Categorias
│       │   │   ├── Domain/
│       │   │   ├── Infrastructure/
│       │   │   └── UseCases/
│       │   ├── Product/        → Módulo de Produtos
│       │   │   ├── Domain/
│       │   │   ├── Infrastructure/
│       │   │   └── UseCases/
│       │   ├── Order/          → Módulo de Pedidos
│       │   │   ├── Domain/
│       │   │   ├── Infrastructure/
│       │   │   └── UseCases/
│       │   └── Movement/       → Módulo de Movimentações
│       │       ├── Domain/
│       │       ├── Infrastructure/
│       │       └── UseCases/
│       ├── Config/
│       │   └── Database.php    → Configurações do banco
│       ├── Database/
│       │   ├── Connection.php  → Singleton de conexão PDO
│       │   ├── QueryBuilder.php → Query Builder customizado
│       │   ├── Migration.php   → Sistema de migrations
│       │   ├── Drivers/        → Drivers de banco de dados
│       │   └── Migrations/     → Arquivos de migration
│       ├── Http/
│       │   ├── Dispatcher.php  → Despachador de rotas
│       │   └── Route.php       → Sistema de roteamento
│       ├── Interfaces/
│       │   └── *Controller.php → Controllers da aplicação
│       └── Routes/
│           └── api.php         → Definição de rotas
├── frontend/
│   ├── admin.php               → Painel administrativo
│   ├── home.php                → Página inicial (catálogo)
│   ├── css/                    → Estilos CSS
│   │   ├── style.css
│   │   └── admin.css
│   └── js/                     → Scripts JavaScript
│       ├── home.js
│       └── admin/
├── docker-compose.yml          → Orquestração de containers
├── Dockerfile                  → Imagem PHP + Apache
├── .env                        → Variáveis de ambiente
└── README.md
```

---

## 🔧 Instalação e Configuração

### 1. Clone o repositório

```bash
git clone <url-do-repositorio>
cd api
```

### 2. Configure as variáveis de ambiente

Use o arquivo `.env-example` como referência:

```env
DB_DRIVER=pgsql
DB_HOST=
DB_PORT=
DB_NAME=
DB_USER=
DB_PASS=
```

### 3. Inicie os containers

```bash
docker compose up -d --build
```

Isso irá iniciar:
- **app** (PHP + Apache): http://localhost:8080/home
- **db** (PostgreSQL): localhost:5432

### 4. Execute as migrations

```bash
docker compose exec app php /var/www/html/src/Database/Migrations/Migrate.php
```

---

## 🔄 Fluxo de Execução

1. O Docker Compose inicia os containers (app + db) com healthcheck
2. O Apache recebe requisições HTTP na porta 8080
3. O arquivo `.htaccess` redireciona requisições para `index.php`
4. O `index.php` carrega o autoloader PSR-4 customizado
5. O `Dispatcher` analisa a URI e identifica a rota correspondente
6. O `Controller` apropriado é instanciado e o método correto é invocado
7. O `Controller` delega a lógica de negócio para o `UseCase`
8. O `UseCase` utiliza o `Repository` (interface) para acessar dados
9. O `Repository` concreto usa o `QueryBuilder` para construir queries SQL dinâmicas
10. O `QueryBuilder` executa a query via `PDO` e retorna os resultados
11. Os dados são transformados em entidades de domínio
12. A resposta é serializada em JSON e retornada ao cliente
13. O front-end JavaScript consome a API e atualiza a interface

---

## 🗄️ MIGRATIONS

### Executar migrations (UP)

Aplica todas as migrations pendentes no banco de dados:

```bash
docker compose exec app php /var/www/html/src/Database/Migrations/Migrate.php
```

### Reverter migrations (DOWN)

Reverte as migrations executadas:

```bash
docker compose exec app php /var/www/html/src/Database/Migrations/RollbackMigrate.php
```

### Migrations Disponíveis

1. **20260302_01_CreateCategoriesTable.php** - Cria tabela de categorias
2. **20260303_02_CreateProductsTable.php** - Cria tabela de produtos com FK para categorias
3. **20260303_03_CreateOrdersTable.php** - Cria tabela de pedidos
4. **20260303_04_CreateProductsOrdersTable.php** - Cria tabela de relacionamento produtos-pedidos
5. **20260303_05_CreateMovementsTable.php** - Cria tabela de movimentações com ENUMs customizados

---

## 🧠 Banco de Dados

### Estrutura de Tabelas

#### categories
```sql
id          VARCHAR(36)  PRIMARY KEY
name        VARCHAR(255) NOT NULL UNIQUE
description TEXT         NULL
created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
```

#### products
```sql
id          VARCHAR(36)  PRIMARY KEY
category_id VARCHAR(36)  NOT NULL → FOREIGN KEY (categories.id)
name        VARCHAR(255) NOT NULL
description TEXT         NULL
price       DECIMAL      NOT NULL CHECK (price > 0)
stock       INT          NOT NULL CHECK (stock >= 0)
created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
```

#### orders
```sql
id           VARCHAR(36)  PRIMARY KEY
total_amount DECIMAL      NOT NULL CHECK (total_amount >= 0)
created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
updated_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
```

#### products_orders (Many-to-Many)
```sql
order_id    VARCHAR(36)  → FOREIGN KEY (orders.id)
product_id  VARCHAR(36)  → FOREIGN KEY (products.id)
quantity    INT          NOT NULL CHECK (quantity > 0)
unit_price  DECIMAL      NOT NULL CHECK (unit_price > 0)
PRIMARY KEY (order_id, product_id)
```

#### movements
```sql
id          VARCHAR(36)       PRIMARY KEY
product_id  VARCHAR(36)       NOT NULL → FOREIGN KEY (products.id)
order_id    VARCHAR(36)       NULL → FOREIGN KEY (orders.id)
type        movement_type     NOT NULL (entrada | saida)
quantity    INT               NOT NULL CHECK (quantity > 0)
moved_at    TIMESTAMP         NOT NULL
reason      movement_reason   NOT NULL (venda | reajuste | reposicao)
```

### Tipos Customizados (PostgreSQL ENUMs)

#### movement_type
```sql
CREATE TYPE movement_type AS ENUM ('entrada', 'saida');
```

#### movement_reason
```sql
CREATE TYPE movement_reason AS ENUM ('venda', 'reajuste', 'reposicao');
```

### Índices

- `idx_products_category_id` - Otimiza buscas de produtos por categoria
- `idx_movements_product_id` - Otimiza consultas de movimentações por produto
- `idx_movements_order_id` - Otimiza consultas de movimentações por pedido

---

## 🌐 Acesso à Aplicação

- **Frontend (Catálogo)**: http://localhost:8080/frontend/home.php
- **Painel Administrativo**: http://localhost:8080/frontend/admin.php
- **API Base URL**: http://localhost:8080/api

---

## 📊 Endpoints da API

### Categorias

- `GET    /api/categories` - Lista todas as categorias
- `GET    /api/categories/:id` - Busca uma categoria por ID
- `POST   /api/categories` - Cria uma nova categoria
- `PUT    /api/categories/:id` - Atualiza uma categoria
- `DELETE /api/categories/:id` - Remove uma categoria

### Produtos

- `GET    /api/products` - Lista todos os produtos
- `GET    /api/products/:id` - Busca um produto por ID
- `POST   /api/products` - Cria um novo produto
- `PUT    /api/products/:id` - Atualiza um produto
- `DELETE /api/products/:id` - Remove um produto

### Pedidos

- `GET    /api/orders` - Lista todos os pedidos
- `GET    /api/orders/:id` - Busca um pedido por ID
- `POST   /api/orders` - Cria um novo pedido
- `PUT    /api/orders/:id` - Atualiza um pedido
- `DELETE /api/orders/:id` - Remove um pedido

### Movimentações

- `GET    /api/movements` - Lista todas as movimentações
- `POST   /api/movements` - Cria uma nova movimentação

---

## 📚 Funcionalidades

### Sistema de Migrations
- Versionamento de banco de dados
- Tracking de migrations executadas via tabela `migrations`
- Suporte a rollback total ou parcial
- Migrations organizadas cronologicamente
- Validação de ordem de execução

### Query Builder
- Construção dinâmica de queries SQL
- Métodos fluentes para SELECT, INSERT, UPDATE, DELETE
- Suporte a JOINs, WHERE, ORDER BY
- Proteção contra SQL Injection via prepared statements
- Binding automático de parâmetros

### Controle de Estoque
- Registro de movimentações de entrada e saída
- Rastreamento por motivo (venda, reajuste, reposição)
- Vinculação com pedidos quando aplicável
- Atualização automática de estoque em movimentações

### Arquitetura em Camadas
- **Domain Layer**: Entidades puras com regras de negócio
- **Application Layer**: Casos de uso isolados e testáveis
- **Infrastructure Layer**: Implementação de repositórios e persistência
- **Presentation Layer**: Controllers para exposição da API

---

## 🛠️ Comandos Úteis

### Gerenciamento de Containers

```bash
# Iniciar containers
docker compose up -d

# Parar containers
docker compose down

# Parar e remover volumes (apaga o banco!)
docker compose down -v

# Reconstruir containers
docker compose up -d --build

# Verificar logs
docker compose logs -f

# Verificar status
docker compose ps
```

### Acesso aos Containers

```bash
# Acessar container PHP
docker compose exec app bash

# Acessar PostgreSQL
docker compose exec db psql -U admin -d api_db

# Executar comandos PHP
docker compose exec app php -v
```

### Banco de Dados

```bash
# Executar migrations
docker compose exec app php /var/www/html/src/Database/Migrations/Migrate.php

# Reverter migrations
docker compose exec app php /var/www/html/src/Database/Migrations/RollbackMigrate.php
```

---

## 🏗️ Arquitetura

O projeto segue os princípios de **Clean Architecture** e **Domain-Driven Design (DDD)**:

### Princípios Aplicados

- **Dependency Inversion**: Controllers dependem de interfaces, não de implementações concretas
- **Single Responsibility**: Cada classe tem uma responsabilidade única e bem definida
- **Open/Closed**: Extensível via interfaces, fechado para modificação
- **Interface Segregation**: Interfaces específicas por contexto
- **Separation of Concerns**: Separação clara entre camadas

### Camadas

1. **Domain Layer**: Entidades puras de domínio sem dependências externas
2. **Application Layer**: Casos de uso que orquestram a lógica de negócio
3. **Infrastructure Layer**: Repositórios concretos e acesso ao banco de dados
4. **Presentation Layer**: Controllers HTTP e serialização de respostas

### Fluxo de Dados

```
Request → Controller → UseCase → Repository → QueryBuilder → Database
                                      ↓
Response ← JSON ← Entity ← Result ← PDO ← Query
```


## 🔒 Características de Segurança

- Prepared statements para prevenir SQL Injection
- Validação de tipos via type hints do PHP
- Constraints de banco de dados (CHECK, FOREIGN KEY)
- Sanitização de saída nos controllers
- Separação de responsabilidades reduz superfície de ataque
- Variáveis de ambiente para credenciais sensíveis
- Healthcheck do banco antes de aceitar requisições

---

## 📝 Convenções e Padrões

### Nomenclatura

- **Classes**: PascalCase (ex: `ProductRepository`)
- **Métodos**: camelCase (ex: `findById()`)
- **Tabelas**: snake_case plural (ex: `products_orders`)
- **Variáveis**: snake_case (ex: `$total_amount`)

### Estrutura de Classes

- **Entities**: Somente getters, imutabilidade via constructor
- **Repositories**: Implementam interface do domínio
- **UseCases**: Um método `execute()` com responsabilidade única
- **Controllers**: Métodos HTTP (index, show, store, update, destroy)

### Timezone

O projeto está configurado para usar o timezone **America/Sao_Paulo**.

---

## ⭐ E por fim, fica aqui o meu agradecimento especial aos mentores Émerson Olveira e Pedro Muller que desde o início me incentivaram e esclareceram dúvidas sempre que eu precisava.
