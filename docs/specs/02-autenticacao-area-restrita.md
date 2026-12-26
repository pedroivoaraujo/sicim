# Especificação 02 — Autenticação da Área Restrita (Laravel Sanctum)

**Data:** 2026-12-25
**Status:** Aprovada pelo usuário ("vamos para a parte da área restrita: cria a página de autenticação. Vamos utilizar o sanctum.")

## 1. Arquitetura e Fluxo de Autenticação
- **Mecanismo:** Laravel Sanctum com tokens pessoais (`Bearer Token` via `Authorization: Bearer <token>`), permitindo comunicação stateless entre `frontend/` (`localhost:5173`) e `backend/` (`localhost:8000`) e compatibilidade futura com hospedagem separada na Vercel.
- **Cadastro público:** Desabilitado. Usuários autorizados são criados via seeder de desenvolvimento ou comando Artisan (`php artisan sicim:create-user`).

## 2. Contratos da API (`/api/auth/*`)
1. `POST /api/auth/login`
   - **Payload:** `{ "email": "string (required, email)", "password": "string (required)" }`
   - **200 OK:** `{ "token": "string", "user": { "id": int, "name": "string", "email": "string" } }`
   - **422 Unprocessable Entity:** credenciais inválidas ou campos obrigatórios ausentes.
2. `GET /api/auth/me` (protegida por `auth:sanctum`)
   - **200 OK:** `{ "user": { "id": int, "name": "string", "email": "string" } }`
   - **401 Unauthorized:** token ausente ou inválido.
3. `POST /api/auth/logout` (protegida por `auth:sanctum`)
   - Revoga o token atual (`currentAccessToken()->delete()`).
   - **200 OK:** `{ "message": "Sessão encerrada com sucesso." }`

## 3. Interface Frontend (`GovBR-DS` + Vue 3.5)
- **`/area-restrita/login`:**
  - Formulário padrão GovBR-DS (`br-card`, `br-input` para e-mail e senha com botão de exibir/ocultar senha, `br-button primary`).
  - Mensagem de erro acessível (`br-message danger`) para credenciais inválidas ou falha de rede.
- **`/area-restrita` (protegida por guard do Vue Router):**
  - Se não autenticado (ou token expirado/inválido), redireciona para `/area-restrita/login`.
  - Se autenticado, exibe painel da Área Restrita com dados do usuário, botão de **Sair** (`logout`) e atalhos para os futuros módulos de cadastro (Níveis Hornbostel-Sachs e Instrumentos).
