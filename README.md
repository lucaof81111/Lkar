# LKCar

Aplicação Laravel que simula um portal de compra e venda de veículos com áreas pública e administrativa. O projeto segue todos os requisitos descritos no enunciado: autenticação nativa, CRUD completo de marcas, modelos, cores e veículos, validações obrigatórias e uso de templates Blade com `@extends`, `@section` e `@yield`. 

## ✅ Funcionalidades

- Catálogo público com filtros por marca e termo de busca, cards responsivos e página de detalhes com galeria de fotos.
- Autenticação Laravel Breeze (Blade) e redirecionamento automático para o painel admin.
- CRUD de marcas, modelos, cores e veículos, com paginação Bootstrap e mensagens de feedback.
- Cadastro de veículos com validação obrigatória de ano, quilometragem, valor e pelo menos 3 URLs de fotos.
- Seeders com dados reais de demonstração e usuário administrador pronto para uso.
- Layout baseado em Bootstrap 5 com CSS adicional em `resources/css/app.css` e componente de layout reutilizável em `resources/views/layouts`.
- Prints ilustrativos das telas em `docs/screenshots`, conforme solicitado.

## 🛠️ Requisitos

- PHP 8.2+
- Composer 2.6+
- Node.js 18+ e npm 10+
- MySQL acessível em `127.0.0.1:3306` (usuário `root`, senha `root`, banco `lkcar`)

## ⚙️ Como rodar

```bash
# 1. Dependências
composer install
npm install

# 2. Variáveis de ambiente
cp .env.example .env
php artisan key:generate
# confirme os valores: DB_DATABASE=lkcar, DB_USERNAME=root, DB_PASSWORD=root

# 3. Migrar e popular
php artisan migrate --seed

# 4. Gerar assets (produção ou desenvolvimento)
npm run build    # ou npm run dev

# 5. Subir o servidor local
php artisan serve
```

O site ficará disponível em `http://localhost:8000`.

## 🔐 Credenciais do administrador

- **E-mail:** `admin@lkcar.com`  
- **Senha:** `lkcar123`

Após autenticar você será direcionado automaticamente para `http://localhost:8000/admin`.

## 🧱 Arquitetura

- **Rotas públicas:** definidas em `routes/web.php`, controladas por `PublicVehicleController` (listagem + detalhes).
- **Área administrativa:** grupo `/admin` protegido por `auth` + `verified`, com controllers em `app/Http/Controllers/Admin` para cada entidade.
- **Modelos e relacionamentos:** `Brand`, `CarModel`, `Color`, `Vehicle` e `VehiclePhoto` com migrations dedicadas e seeders completos.
- **Templates:** `resources/views/layouts/base.blade.php` (site) e `layouts/admin.blade.php` (painel) usando `@section/@yield`.
- **Estilo:** Bootstrap 5 + classe utilitárias próprias (ver `resources/css/app.css`). Paginação adaptada via `Paginator::useBootstrapFive()`.

## 🖼️ Prints exigidos

Os arquivos estão na pasta `docs/screenshots`:

| Tela | Arquivo |
| --- | --- |
| Catálogo público | `docs/screenshots/public-home.png` |
| Detalhes do veículo | `docs/screenshots/public-detail.png` |
| Dashboard administrativo | `docs/screenshots/admin-dashboard.png` |
| Gestão de veículos | `docs/screenshots/admin-vehicles.png` |
| Gestão de marcas/modelos/cores | `docs/screenshots/admin-brands.png` |
| Formulário de veículos | `docs/screenshots/admin-vehicle-form.png` |

> As imagens são ilustrativas para documentação. Execute o sistema localmente para visualizar as telas reais.

## 🧪 Roteiro rápido de testes manuais

1. Acessar `http://localhost:8000/`, testar filtros por marca e termo e abrir os detalhes de um veículo.
2. Logar com o administrador e validar cada CRUD (marcas, modelos, cores, veículos).
3. Cadastrar um veículo com no mínimo 3 URLs de fotos e conferir se ele aparece na área pública.
4. Editar e excluir registros para checar mensagens de sucesso e validações.

## 📁 Pastas relevantes

- `app/Http/Controllers/PublicVehicleController.php` – fluxo público (home + detalhes).
- `app/Http/Controllers/Admin/*.php` – dashboard e CRUDs.
- `resources/views/public` – templates da área pública.
- `resources/views/admin` – dashboard, tabelas e formulários.
- `docs/screenshots` – prints exigidos pelo enunciado.

## 📄 Licença

Projeto acadêmico, destinado a fins educativos.
