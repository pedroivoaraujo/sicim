# HANDOFF.md — Checkpoint de Retomada

**Sessão:** Níveis, subníveis, descrições cumulativas e sufixos (-) Hornbostel-Sachs
**Data:** 2026-12-25

## O que foi concluído e validado
1. **Especificação:** `docs/specs/03-niveis-hornbostel-sachs.md`.
2. **Backend (`Laravel 13 + PostgreSQL 19`):**
   - Migration `2026_12_25_000001_create_hornbostel_sachs_tables.php` executada no PostgreSQL 19.
   - Models `HornbostelSachsLevel` (ancestrais, descrição cumulativa, `suggestNextCode`) e `HornbostelSachsSuffix` (`normalizeCode`).
   - Controller `HornbostelSachsController` e rotas em `routes/api.php` (públicas `/api/classification/*` e protegidas `/api/admin/classification/*`).
   - Seeder `HornbostelSachsSeeder` populado no PostgreSQL 19.
   - `cd backend && php artisan test`: **13 testes passando** (61 asserções).
3. **Frontend (`Vue 3.5 + GovBR-DS`):**
   - `frontend/src/services/classificationApi.js`
   - `frontend/src/views/AdminClassificationView.vue` (`/area-restrita/classificacao`, protegido por Sanctum)
   - `frontend/src/views/PublicClassificationView.vue` (`/classificacao`, consulta pública)
   - `npm --prefix frontend test` (2/2), `lint` (0 erros) e `build` (271 ms) validados.

## Próximos passos (Bloqueados pelo Gate de Especificação)
Antes de codificar o CRUD de **Instrumentos Musicais** (`/instrumentos` e `/area-restrita/instrumentos`), validar com o usuário:
1. Campos do instrumento (nome, nomes alternativos, descrição, detalhes técnicos, origem, materiais, URL de imagem/mídia).
2. Regras de vínculo com Hornbostel-Sachs: classificação assistida na árvore, propagação para níveis superiores/inferiores e múltiplas classificações (`+`) com texto `"Este instrumento também é: ..."`.
