# Products API Challenge

API RESTful desenvolvida em Laravel para gerenciamento de produtos, implementando boas práticas de arquitetura, cache, filas assíncronas, testes automatizados e ambiente Docker.

---

# Tecnologias

- PHP 8.3
- Laravel 13
- SQLite
- Eloquent ORM
- Database Queue
- Notifications
- API Resources
- Form Requests
- Soft Deletes
- Cache
- Docker
- Docker Compose

---

# Funcionalidades

## Produtos

- Criar produto
- Listar produtos
- Buscar produto por UUID
- Atualizar produto
- Remover produto (Soft Delete)

---

# Regras implementadas

## UUID como identificador público

Produtos utilizam UUID nas rotas e respostas da API.

Exemplo:

```http
GET /api/products/{uuid}
```

---

## Slug automático e único

Slugs são gerados automaticamente a partir do nome do produto.

Exemplo:

```text
mouse-ultra
mouse-ultra-1
mouse-ultra-2
```

Se um produto for removido via soft delete, o slug pode ser reutilizado.

---

# Relacionamentos

## Categoria (1:N)

```text
Product -> belongsTo Category
Category -> hasMany Products
```

---

## Tags (N:N)

```text
Product <-> Tags
```

Tabela pivot:

```text
product_tag
```

---

# Cache

Endpoints com cache:

```http
GET /api/products
GET /api/products/{uuid}
```

Cache invalidado em:

- criação
- atualização
- exclusão

---

# Paginação

```http
GET /api/products?page=1
```

---

# Notifications + Queue Assíncrona

Eventos assíncronos implementados:

- Produto criado
- Produto removido

Processados via:

```bash
php artisan queue:work
```

Driver utilizado:

```env
QUEUE_CONNECTION=database
```

Mailer utilizado:

```env
MAIL_MAILER=log
```

Logs de notificações:

```text
storage/logs/laravel.log
```

---

# Docker

Subir ambiente completo:

```bash
docker compose up --build
```

API disponível em:

```text
http://localhost:8000/api/products
```

Parar containers:

```bash
docker compose down
```

---

# Validação da Queue no Docker

Monitorar processamento da fila:

```bash
docker compose logs -f queue
```

Ao criar um produto, o worker processa:

```text
App\Notifications\ProductCreatedNotification ... DONE
```

---

# Instalação local

## Clonar projeto

```bash
git clone <repo>
cd products-api
```

---

## Instalar dependências

```bash
composer install
```

---

## Configurar ambiente

```bash
cp .env.example .env
```

---

## Gerar chave

```bash
php artisan key:generate
```

---

## Rodar migrations

```bash
php artisan migrate
```

---

## Rodar seeders

```bash
php artisan db:seed
```

---

## Iniciar API

```bash
php artisan serve
```

---

## Iniciar worker da fila

Em outro terminal:

```bash
php artisan queue:work
```

---

# Rodando testes

Executar:

```bash
php artisan test
```

Testes cobrem:

- CRUD de produtos
- UUID lookup
- Soft delete
- Feature tests

---

# Endpoints

## Criar produto

```http
POST /api/products
```

Body:

```json
{
  "name": "Headset Gamer",
  "price": 399.90,
  "description": "Headset surround",
  "category_uuid": "UUID_DA_CATEGORIA"
}
```

---

## Listar produtos

```http
GET /api/products
```

---

## Buscar produto

```http
GET /api/products/{uuid}
```

---

## Atualizar produto

```http
PUT /api/products/{uuid}
```

---

## Remover produto

```http
DELETE /api/products/{uuid}
```

---

# Estrutura do projeto

```text
app/
├── Models
├── Http/Controllers
├── Http/Requests
├── Http/Resources
├── Notifications
└── Services

tests/
└── Feature

docker/
├── Dockerfile
└── compose.yaml
```

---

# Implementado

- CRUD completo
- UUID
- Slug único
- Soft delete
- Relacionamentos
- Cache
- Paginação
- Queue assíncrona
- Notifications
- Docker
- Feature Tests

---

# Observações

- Banco utilizado: SQLite
- Filas processadas via Database Queue
- Notificações registradas em log para validação do fluxo assíncrono
- Projeto preparado para execução local ou via Docker