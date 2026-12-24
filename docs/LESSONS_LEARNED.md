# LESSONS_LEARNED.md — Registro Anti-Recorrência

Todo erro ou falha corrigida no projeto deve ser documentada aqui no mesmo turno, acompanhada do respectivo teste de blindagem (guard rail).

## Modelo de Registro
- **Data:** YYYY-MM-DD
- **Contexto / Sintoma:** O que falhou e em qual camada.
- **Causa Raiz:** Por que aconteceu.
- **Correção Aplicada:** O que foi alterado.
- **Teste de Blindagem (Guard Rail):** Caminho do teste automatizado criado para impedir recorrência.

---

## Incidentes Registrados

### 2026-12-21 — Falha no build Docker PHP 8.5.13 ao instalar `opcache` via `docker-php-ext-install`
- **Contexto / Sintoma:** `docker compose up -d --build` falhou no target `backend` durante `docker-php-ext-install ... opcache` com `cp: cannot stat 'modules/*': No such file or directory` (`make: *** [Makefile:89: install-modules] Error 1`).
- **Causa Raiz:** No PHP 8.5, o OPcache passou a ser compilado nativamente no core da linguagem, não sendo mais gerado como extensão compartilhada `.so` em `modules/`.
- **Correção Aplicada:** Removido `opcache` da lista de `docker-php-ext-install` em `docker/backend/Dockerfile`.
- **Teste de Blindagem (Guard Rail):** `backend/tests/Unit/DockerConfigGuardRailTest.php`.

### 2026-12-21 — Container `frontend` saindo com erro 127 (`vite: not found`) por volume anônimo vazio
- **Contexto / Sintoma:** Ao subir o `docker compose`, o container `sicim-frontend` encerrava com `sh: line 0: vite: not found` (exit 127).
- **Causa Raiz:** O volume anônimo `/app/node_modules` no `docker-compose.yml` cria o diretório `/app/node_modules` vazio no container, fazendo com que a checagem `[ ! -d node_modules ]` falhasse em disparar `npm install`.
- **Correção Aplicada:** Alterada a condição em `docker/frontend/Dockerfile` para `[ ! -d node_modules/.bin ]`.
- **Teste de Blindagem (Guard Rail):** `backend/tests/Unit/DockerConfigGuardRailTest.php::test_frontend_dockerfile_checks_node_modules_bin_for_anonymous_volume`.

### 2026-12-22 — Rótulo `.sr-only` visível no breadcrumb e ícones ausentes após instalação de pacotes no container
- **Contexto / Sintoma:** No breadcrumb do GovBR-DS, o texto `Página inicial` aparecia cortado (`na inic`) dentro do botão circular e os ícones Font Awesome não eram exibidos no navegador.
- **Causa Raiz:** (1) O arquivo `@govbr-ds/core/dist/core.min.css` não define a classe utilitária `.sr-only`, fazendo o texto oculto para leitores de tela vazar visualmente e empurrar o ícone para fora do botão circular; (2) O servidor Vite em execução no container `sicim-frontend` havia cacheado erro de resolução antes da sincronização do `node_modules` no volume anônimo.
- **Correção Aplicada:** Definida a classe `.sr-only` e reforçada a `font-family` de `.fas`/`.fa-solid` em `frontend/src/assets/main.css`, além de reiniciar o container `sicim-frontend`.
- **Teste de Blindagem (Guard Rail):** `frontend/tests/guard-rails.test.mjs`.

### 2026-12-23 — Falha ao iniciar `postgres:19-alpine` com volume montado em `/var/lib/postgresql/data`
- **Contexto / Sintoma:** `sicim-postgres` encerrou com código `1` ao subir o `docker compose`, informando erro de compatibilidade de diretório de dados para PostgreSQL 18+.
- **Causa Raiz:** A partir do PostgreSQL 18+, a imagem oficial Docker exige que o volume seja montado em `/var/lib/postgresql` (e não `/var/lib/postgresql/data`), organizando os dados em subdiretório versionado para compatibilidade com `pg_ctlcluster`/`pg_upgrade`.
- **Correção Aplicada:** Alterado o volume em `docker-compose.yml` para `postgres_data:/var/lib/postgresql`.
- **Teste de Blindagem (Guard Rail):** `backend/tests/Unit/DockerConfigGuardRailTest.php::test_postgres_19_volume_mounts_at_var_lib_postgresql_not_data_subdir`.
