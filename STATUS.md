# STATUS.md — Sistema de Classificação de Instrumentos Musicais (SICIM)

**Última atualização:** 2026-12-25

## Stack Definida
- **Backend:** Laravel 13 (`laravel/framework v13.47.0`) + Laravel Sanctum + PHP `8.5.13` em `backend/`
- **Frontend:** Vue.js `3.5` (`vue ^3.5.47`, JavaScript, Vite, Vue Router, `@govbr-ds/core`, `@fortawesome/fontawesome-free`) em `frontend/`
- **Banco de Dados:** PostgreSQL 19 (`postgres:19-alpine` no Docker Compose, porta `5432`)
- **Infraestrutura Local:** Docker Compose (`docker-compose.yml` + `docker/`)
- **Hospedagem Alvo:** Vercel (viável com ressalvas arquiteturais via `vercel-php@0.9.0` para o backend + build estático para o frontend + PostgreSQL gerenciado externo com SSL)

## Estado Atual
- [x] Estrutura de governança e continuidade criada (`AGENTS.md`, `STATUS.md`, `HANDOFF.md`, `docs/LESSONS_LEARNED.md`)
- [x] Configuração Docker (`docker/` e `docker-compose.yml`) com PHP 8.5.13 + Nginx + Vue 3.5 + PostgreSQL 19
- [x] Página Inicial do SICIM implementada (`docs/specs/01-homepage-govbr.md`) com base no GovBR-DS e no artigo do autor
- [x] Autenticação da Área Restrita com **Laravel Sanctum** (`docs/specs/02-autenticacao-area-restrita.md`)
- [x] Módulo de Níveis, Subníveis, Descrições Cumulativas e Sufixos (`-`) Hornbostel-Sachs (`docs/specs/03-niveis-hornbostel-sachs.md`)
- [x] Importação completa das 680 categorias Hornbostel-Sachs do apêndice para o PostgreSQL 19 (`HornbostelSachsImportSeeder`, com campos PT/EN/ES prontos para revisão na Área Restrita)
- [ ] Gate de Especificação do Cadastro de Instrumentos Musicais (catalogação assistida, propagação hierárquica e múltiplas classificações `+` no PostgreSQL 19)

## Decisões Arquiteturais
1. **Separação `backend/` e `frontend/`:** Monorepo com dois diretórios independentes orquestrados localmente via Docker Compose.
2. **Design System:** Adoção de `@govbr-ds/core` (Padrão Digital de Governo) com tipografia `Rawline` e textos da concepção original do SICIM.
3. **Banco de Dados:** PostgreSQL 19 (`pdo_pgsql` no PHP 8.5.13).
4. **Autenticação:** Laravel Sanctum com `Bearer Token` stateless (`/api/auth/login`, `/api/auth/me`, `/api/auth/logout`) e sem auto-cadastro público.
5. **Classificação Hornbostel-Sachs:** Descrição organológica cumulativa calculada dinamicamente da raiz até o nível corrente, geração automática do próximo código H-S, proteção contra remoção de níveis com subníveis e normalização de sufixos `-`.
6. **Controle de Acesso e Navegação:** Menu público com 4 itens (`Início`, `Classificação Hornbostel-Sachs`, `Catálogo de Instrumentos`, `Área Restrita`). Cadastros restritos exclusivamente à `Área Restrita` autenticada.
