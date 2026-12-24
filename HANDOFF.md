# HANDOFF.md — Checkpoint de Retomada

**Sessão:** Migração do banco para PostgreSQL 19
**Data:** 2026-12-23

## O que foi concluído e validado
1. **PostgreSQL 19 no Docker:**
   - Adicionado serviço `postgres` (`postgres:19-alpine`, porta `5432`, volume `postgres_data:/var/lib/postgresql`, healthcheck `pg_isready`) em `docker-compose.yml`.
   - Adicionadas `libpq-dev`, `pdo_pgsql` e `pgsql` em `docker/backend/Dockerfile` (PHP 8.5.13).
   - Configurados `backend/.env` e `backend/.env.example` para `DB_CONNECTION=pgsql` (`DB_HOST=postgres`, `DB_DATABASE=sicim`).
2. **Validação:**
   - `php artisan migrate --force` executado com sucesso no container `sicim-backend` contra `PostgreSQL 19.0`.
   - Testes de blindagem no host (`cd backend && php artisan test`): 5 testes passando (12 asserções).
   - Todos os 4 containers no ar (`sicim-postgres` healthy, `sicim-backend`, `sicim-nginx`, `sicim-frontend`).

## Próximos passos (Bloqueados pelo Gate de Especificação)
Antes de codificar os CRUDs da `Área Restrita`, validar com o usuário:
1. Modelo relacional no PostgreSQL 19 (`hornbostel_sachs_levels`, `hornbostel_sachs_suffixes`, `instruments`, pivôs para classificações múltiplas `+` e propagação hierárquica).
2. Campos exatos do cadastro de Instrumentos Musicais (descrição, detalhes técnicos, origem, imagens).
3. Fluxo de autenticação da `Área Restrita` (Laravel Sanctum / login com e-mail e senha).
4. Carga inicial (seed) com as grandes classes Hornbostel-Sachs em português brasileiro.
