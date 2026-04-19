# Products API Challenge — Estrutura e Cronologia do Desenvolvimento

## Objetivo

Desenvolver uma API RESTful para gerenciamento de produtos utilizando Laravel, contemplando:

- CRUD completo
- UUID em rotas
- Slugs únicos
- Soft Deletes
- Paginação
- Cache
- Filas assíncronas (Queue)
- Notificações
- Testes automatizados
- Docker

---

# Etapas de desenvolvimento

## 1. Estrutura inicial do projeto

Criação do projeto Laravel e configuração da base da aplicação.

Estrutura criada:

- Models
- Migrations
- Seeders
- Controllers
- API Routes

Entidades modeladas:

- Product
- Category
- Tag

Relacionamentos:

```text
Product belongsTo Category

Product belongsToMany Tags
```

Objetivo:

Criar uma base organizada para evolução incremental dos requisitos.

---

## 2. UUID como identificador público

Implementado UUID em Product e Category.

Finalidade:

- evitar exposição de IDs sequenciais
- melhorar segurança
- atender requisito do desafio

Implementação:

- geração automática com:

```php
Str::uuid()
```

- resolução de rotas com:

```php
getRouteKeyName()
```

---

## 3. Slug único automático

Foi criado um Service dedicado:

```text
ProductSlugService
```

Responsável por:

- gerar slug automaticamente
- garantir unicidade
- tratar duplicidade

Exemplo:

```text
mouse-ultra
mouse-ultra-1
mouse-ultra-2
```

Decisão técnica:

Mesmo com Soft Delete, slugs antigos não são reutilizados, para preservar histórico e consistência de URLs.

---

## 4. API Resources

Padronização das respostas com:

```text
ProductResource
```

Objetivo:

- desacoplar Model do JSON
- controlar payload
- seguir boas práticas do Laravel

---

## 5. Form Requests

Validação separada em:

- StoreProductRequest
- UpdateProductRequest

Objetivo:

- manter controller limpo
- separar responsabilidades
- centralizar validações

---

## 6. Soft Delete

Implementado:

```php
use SoftDeletes;
```

Objetivo:

Preservar histórico sem exclusão física dos registros.

---

## 7. Paginação + Cache

Implementado com:

```php
paginate()
Cache::remember()
```

Objetivo:

- performance
- escalabilidade
- otimização de consultas

Também implementada invalidação de cache em:

- create
- update
- delete

---

## 8. Queue + Notifications

Implementado:

- ProductCreatedNotification

- ProductDeletedNotification

Processamento assíncrono via:

```bash
php artisan queue:work
```

Depois validado também via Docker com:

```bash
docker compose logs -f queue
```

---

## 9. Dockerização

Projeto preparado para execução com:

- Docker
- Docker Compose

Containers criados:

- app
- queue

Validação realizada com:

```bash
docker compose up --build
```

---

## 10. Testes automatizados

Feature tests cobrindo:

- listagem
- criação
- busca por UUID
- soft delete

Execução:

```bash
php artisan test
```

Todos os testes passando.

---

# Dificuldades encontradas e resolução

## Problema 1 — Regras de slug com exclusão

Dúvida inicial:

Após excluir um produto:

```text
mouse-ultra-1
```

um novo produto deveria reutilizar esse slug ou gerar sequência nova?

Solução adotada:

Não reutilizar slugs deletados.

Motivo:

- evitar colisões históricas
- preservar URLs antigas
- manter consistência

---

## Problema 2 — Cache com paginação

Ao implementar cache em listagem paginada, ocorreu erro envolvendo:

```text
LengthAwarePaginator
```

Causa:

Tentativa de serializar paginator diretamente em cache.

Solução:

Ajuste da estratégia de cache para compatibilidade com paginação.

---

## Problema 3 — Docker + SQLite

Durante Dockerização, migrations falhavam porque:

- banco SQLite não existia no container
- permissões de diretórios impediam bootstrap

Solução:

Ajustado Dockerfile para criar:

```bash
database/database.sqlite
storage/
bootstrap/cache/
```

antes da execução das migrations.

---

## Problema 4 — Queue assíncrona no Docker

Inicialmente filas não processavam corretamente.

Problema:

```env
QUEUE_CONNECTION
```

precisou ser ajustado e validado no ambiente containerizado.

Solução:

Configuração correta:

```env
QUEUE_CONNECTION=database
```

e validação do worker:

```bash
docker compose exec queue php artisan queue:work --once
```

---

# Estrutura adotada

Separação por responsabilidades:

- Controllers
- Form Requests
- Resources
- Services
- Notifications
- Feature Tests

Objetivo:

Melhor organização, manutenção e extensibilidade.

---

# Decisões técnicas

## Service para geração de slug

Evitar lógica de negócio no Controller.

Centralizar responsabilidade.

---

## UUID

Segurança e aderência ao desafio.

---

## Slugs excluídos não reutilizados

Preservação histórica.

---

## Queue assíncrona

Simular processamento real desacoplado.

---

# Melhorias futuras

Caso evoluísse:

- filtros por categoria
- busca textual
- versionamento da API
- autenticação
- CI/CD pipeline
- documentação OpenAPI/Swagger

---

# Resultado

Todos os requisitos do desafio implementados.

Todos os testes automatizados passando.

Queue assíncrona validada.

Projeto dockerizado.

Entrega realizada com requisitos obrigatórios e adicionais.