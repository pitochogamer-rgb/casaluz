# CasaLuz — Loja Online de Iluminação

Projeto desenvolvido para a unidade curricular **Aplicações Centradas em Redes** (ESTG, 2026/2027).

Loja online em **Laravel 13 + MySQL**, com catálogo por categorias, carrinho, checkout,
histórico de compras do cliente e área de administração com CRUD de produtos e categorias.

---

## Funcionalidades

**Área pública (sem login)**
- Página inicial com categorias em destaque e produtos em destaque aleatórios
- Catálogo com pesquisa por nome/descrição e ordenação por preço (ascendente/descendente)
- Página de detalhe de cada produto, com produtos relacionados
- Listagem de categorias e respetivos produtos
- Carrinho de compras (sessão)
- Página de contactos com formulário e envio de email
- Layout comum, responsivo, com paginação

**Área autenticada (cliente)**
- Registo e login (Laravel Breeze)
- Checkout com morada e telefone, gerando encomenda e respetivas linhas
- Histórico de encomendas e detalhe de cada encomenda
- Gestão de perfil

**Área de administração (admin)**
- Painel com indicadores (produtos, categorias, encomendas, receita)
- CRUD completo de produtos (com validação e upload/URL de imagem)
- CRUD completo de categorias
- O administrador não pode efetuar compras

---

## Stack

| Camada | Tecnologia |
|---|---|
| Linguagem | PHP 8.3+ |
| Framework | Laravel 13 |
| Base de dados | MySQL 8.4 |
| Autenticação | Laravel Breeze (Blade) |
| Frontend | Blade + CSS próprio (`public/css/loja.css`) |
| Servidor local | Laragon (Apache + PHP + MySQL) |
| Produção | Docker (PHP 8.4 + Apache) no Render |

---

## Instalação local (Laragon)

1. Colocar o projeto em `C:\laragon\www\casaluz`.
2. Criar a base de dados `casaluz` no MySQL (ou pelo phpMyAdmin).
3. Copiar o ambiente e configurar as credenciais:

```bash
cp .env.example .env
php artisan key:generate
```

4. Instalar dependências e preparar a base de dados:

```bash
composer install
php artisan migrate:fresh --seed
```

5. Abrir `http://casaluz.test` (Laragon) ou `php artisan serve`.

### Contas de demonstração

| Perfil | Email | Palavra-passe |
|---|---|---|
| Administrador | `admin@casaluz.pt` | `password` |
| Cliente | `cliente@casaluz.pt` | `password` |

---

## Base de dados

| Tabela | Descrição |
|---|---|
| `users` | Contas de cliente e administrador (`is_admin`) |
| `categorias` | Categorias do catálogo |
| `produtos` | Produtos, com preço, stock, características e imagem |
| `encomendas` | Encomendas por cliente (total, morada, estado) |
| `encomenda_itens` | Linhas de cada encomenda |

Relações principais:

- `categorias` **1:N** `produtos`
- `users` **1:N** `encomendas` **1:N** `encomenda_itens`
- `produtos` **1:N** `encomenda_itens`

---

## Deploy (Render)

O repositório inclui `Dockerfile`, `docker/entrypoint.sh` e `render.yaml`.
O arranque do contentor executa `migrate --force` e `db:seed --force`, pelo que a
base de dados fica criada e populada automaticamente.

Variáveis de ambiente necessárias no Render:

```
APP_ENV=production
APP_DEBUG=false
APP_KEY=<gerada automaticamente>
DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
```

O `APP_URL` é preenchido automaticamente a partir de `RENDER_EXTERNAL_URL`.

---

## Estrutura do projeto

```
app/
  Http/Controllers/        Controladores públicos, de cliente e de admin
  Http/Requests/           Validação (Form Requests)
  Models/                  Categoria, Produto, Encomenda, EncomendaItem, User
database/
  migrations/              Esquema da base de dados
  seeders/                 Dados iniciais (categorias, produtos, contas)
resources/views/
  layouts/                 Layout público, de cliente e de admin
  home.blade.php           Página inicial
  produtos/                Catálogo e detalhe
  carrinho/, checkout/     Carrinho e finalização de compra
  encomendas/              Histórico do cliente
  admin/                   CRUD de produtos e categorias
routes/web.php             Rotas públicas, autenticadas e de administração
public/css/loja.css        Estilo da loja
```
