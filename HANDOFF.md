# HANDOFF.md — Checkpoint de Retomada

**Sessão:** Autenticação da Área Restrita com Laravel Sanctum
**Data:** 2026-12-25

## O que foi concluído e validado
1. **Backend (`Laravel 13 + Sanctum + PostgreSQL 19`):**
   - Instalado `laravel/sanctum` e migrada a tabela `personal_access_tokens` no PostgreSQL 19.
   - Adicionado `HasApiTokens` em `backend/app/Models/User.php`.
   - Criado `backend/app/Http/Controllers/Api/AuthController.php` (`login`, `me`, `logout`) e rotas em `backend/routes/api.php`.
   - Criado comando `php artisan sicim:create-user` e seeder dev (`admin@sicim.local` / `sicim123`).
   - Testes backend (`cd backend && php artisan test`): **9 testes passando** (28 asserções).
   - Smoke test HTTP ao vivo em `http://localhost:8000/api/auth/login` retornando token Sanctum.
2. **Frontend (`Vue 3.5 + GovBR-DS`):**
   - Criado `frontend/src/stores/auth.js` com persistência em `localStorage` e validação via `/api/auth/me`.
   - Criadas `frontend/src/views/LoginView.vue` (`/area-restrita/login`) e `frontend/src/views/RestrictedAreaView.vue` (`/area-restrita`) com guard no `frontend/src/router/index.js`.
   - `npm --prefix frontend test` (2/2), `lint` (0 erros) e `build` (229 ms) validados.

## Próximos passos (Bloqueados pelo Gate de Especificação)
Antes de codificar os CRUDs da `Área Restrita`, validar com o usuário:
1. Modelo relacional no PostgreSQL 19 (`hornbostel_sachs_levels`, `hornbostel_sachs_suffixes`, `instruments`, pivôs para múltiplas classificações `+` e propagação hierárquica).
2. Campos exatos do cadastro de Instrumentos Musicais (descrição, detalhes técnicos, origem, imagens).
3. Carga inicial (seed) com as grandes classes Hornbostel-Sachs em português brasileiro.
