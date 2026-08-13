# NanoUrl

Encurtador de URLs construído com **Laravel 12**. Recebe uma URL longa via API, devolve um
código de 6 caracteres, e redireciona quem acessa o código curto para o destino original —
contando os acessos.

## Como funciona

```
POST /api/urls  { "url": "https://exemplo.com/pagina/muito/longa" }
        ↓
  valida a URL (formato e tamanho máximo de 2048)
        ↓
  gera código aleatório de 6 caracteres, repetindo até achar um livre
        ↓
  201 Created  { "shortened": "http://localhost:8000/aB3xY9" }

GET /aB3xY9
        ↓
  incrementa o contador de cliques → redireciona para a URL original
```

## Endpoints

| Método | Rota | Descrição |
|---|---|---|
| `POST` | `/api/urls` | Encurta uma URL e devolve o código em JSON |
| `GET` | `/{codigo}` | Redireciona para a URL original e conta o acesso |

Exemplo de requisição:

```bash
curl -X POST http://localhost:8000/api/urls \
  -H "Content-Type: application/json" \
  -d '{"url":"https://laravel.com/docs/12.x"}'
```

Resposta:

```json
{
  "id": 1,
  "original": "https://laravel.com/docs/12.x",
  "shortened": "http://localhost:8000/aB3xY9"
}
```

Erro de validação (`422`):

```json
{
  "message": "A URL é obrigatório",
  "errors": { "url": ["A URL é obrigatório"] }
}
```

## Tecnologias

- **PHP 8.2+**
- **Laravel 12**
- **SQLite** (padrão — trocável por MySQL no `.env`)
- **Laravel Sanctum** — autenticação por token, preparada para uso futuro
- **Pest** — framework de testes

## Como rodar

```bash
git clone https://github.com/juliocsg1/nano-url.git
cd nano-url

composer install

cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan serve
```

A aplicação sobe em `http://localhost:8000`.

### Testes

```bash
php artisan test
```

São 7 testes de feature cobrindo o fluxo inteiro: encurtamento, validação de URL
inválida e ausente, redirecionamento, contagem de cliques, 404 para código inexistente
e unicidade dos códigos gerados.

Para usar MySQL em vez de SQLite, ajuste no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nano_url
DB_USERNAME=root
DB_PASSWORD=
```

## Estrutura

```
app/
├── Http/Controllers/UrlController.php   Validação, criação e redirecionamento
├── Services/UrlService.php              Geração do código curto e garantia de unicidade
└── Models/Url.php                       Model Eloquent da tabela urls

database/migrations/
└── 2026_07_30_184102_create_urls_table.php

routes/
├── api.php    POST /api/urls
└── web.php    GET /{codigo}
```

## Detalhes de implementação

**Unicidade do código.** `UrlService::shorten()` gera um código de 6 caracteres com
`Str::random(6)` e repete enquanto o código já existir no banco. A coluna `short_code` tem
índice único, então a garantia existe também no nível do banco.

**Rota de redirecionamento restrita.** `GET /{codigo}` usa a constraint
`->where('code', '[A-Za-z0-9]{6}')` e fica declarada por último em `web.php`. Sem isso,
qualquer caminho da aplicação seria capturado como se fosse um código curto.

**Contagem de cliques.** O redirecionamento usa `increment('clicks')`, que faz um `UPDATE`
atômico no banco em vez de ler, somar e gravar.

**Separação em service.** A lógica de geração do código fica fora do controller, que cuida
só de validação e resposta HTTP.

## Contexto

Projeto desenvolvido na disciplina de Programação Web III do curso Técnico em
Desenvolvimento de Sistemas — ETEC João Belarmino.
