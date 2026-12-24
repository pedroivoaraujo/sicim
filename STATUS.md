# STATUS.md — Sistema de Classificação de Instrumentos Musicais (SICIM)

**Última atualização:** 2026-12-22

## Stack Definida
- **Backend:** Laravel 13 (`laravel/framework v13.47.0`) com PHP `8.5.13` (container `sicim-backend`) em `backend/`
- **Frontend:** Vue.js `3.5` (`vue ^3.5.47`, JavaScript, Vite, Vue Router, `@govbr-ds/core`, `@fortawesome/fontawesome-free`) em `frontend/`
- **Banco de Dados:** PostgreSQL 19 (`postgres:19-alpine` no Docker Compose, porta `5432`)
- **Infraestrutura Local:** Docker Compose (`docker-compose.yml` + `docker/`)
- **Hospedagem Alvo:** Vercel (viável com ressalvas arquiteturais via `vercel-php@0.9.0` para o backend + build estático para o frontend + PostgreSQL gerenciado externo com SSL)

## Estado Atual
- [x] Estrutura de governança e continuidade criada (`AGENTS.md`, `STATUS.md`, `HANDOFF.md`, `docs/LESSONS_LEARNED.md`)
- [x] Instalação base do Laravel 13 em `backend/` (`php artisan test` validado)
- [x] Instalação base do Vue 3.5 (JavaScript) em `frontend/` + `@govbr-ds/core`
- [x] Página Inicial do SICIM implementada (`docs/specs/01-homepage-govbr.md`) com base no GovBR-DS, MVIM e MIMO
- [x] Configuração Docker (`docker/` e `docker-compose.yml`) com PHP 8.5.13 + Nginx + Vue 3.5 + PostgreSQL 19
- [x] Concepção original do SICIM documentada a partir do capítulo do autor em `docs/specs/00-concepcao-sicim.md`
- [ ] Gate de Especificação das features de domínio (Hornbostel-Sachs + Instrumentos + Área Restrita no PostgreSQL 19)

## Decisões Arquiteturais
1. **Separação `backend/` e `frontend/`:** Monorepo com dois diretórios independentes orquestrados localmente via Docker Compose.
2. **Design System:** Adoção de `@govbr-ds/core` (Padrão Digital de Governo) com tipografia `Rawline`, acessibilidade (skip link) e referências organológicas MVIM/MIMO (5 grandes classes Hornbostel-Sachs).
3. **Banco de Dados:** Substituição do Firebase pelo **PostgreSQL 19** (`pdo_pgsql` no PHP 8.5.13), com migrations e modelos relacionais nativos do Laravel 13.
4. **Controle de Acesso e Navegação:** Menu público com 4 itens (`Início`, `Classificação Hornbostel-Sachs`, `Catálogo de Instrumentos`, `Área Restrita`). O cadastro de níveis de classificação e de novos instrumentos será exclusivo da `Área Restrita` autenticada.
5. **Gate de Suposição Zero:** Nenhuma lógica de negócio de Hornbostel-Sachs ou Instrumentos será implementada antes da aprovação da especificação pelo usuário.
