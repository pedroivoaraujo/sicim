# HANDOFF.md — Checkpoint de Retomada

**Sessão:** Criação da Página Inicial do SICIM (GovBR-DS + MVIM + MIMO)
**Data:** 2026-12-22

## O que foi concluído e validado
1. Instalados `@govbr-ds/core` e `@fortawesome/fontawesome-free` em `frontend/` (e sincronizados no container `sicim-frontend`).
2. Criada a especificação [docs/specs/01-homepage-govbr.md](docs/specs/01-homepage-govbr.md).
3. Implementada a Página Inicial e o layout institucional GovBR-DS:
   - `frontend/src/components/AppHeader.vue` (barra de acessibilidade, skip link, alto contraste, `br-header`, busca).
   - `frontend/src/components/AppFooter.vue` (`br-footer` com referências GovBR-DS, MVIM e MIMO).
   - `frontend/src/components/InstrumentDetailModal.vue` (modal acessível `br-modal` para ficha catalográfica).
   - `frontend/src/views/HomeView.vue` (Hero organológico + busca, 5 grandes classes Hornbostel-Sachs, vitrine filtrável de instrumentos, acessos de gestão).
   - `frontend/src/views/ModulePendingView.vue` (rotas `/classificacao`, `/instrumentos` e `/area-restrita` aguardando Gate de Especificação; cadastros restritos exclusivamente à Área Restrita).
4. Validação: `npm --prefix frontend run lint` (0 erros), `npm --prefix frontend run build` (267ms) e `http://localhost:5173` respondendo HTTP 200.

## Próximos passos (Bloqueados pelo Gate de Especificação)
Antes de codificar os CRUDs e a integração com o Firebase, validar com o usuário:
1. Modelo exato da árvore Hornbostel-Sachs (campos, formato do código decimal, profundidade).
2. Modelo exato de Instrumentos Musicais (campos, mídia/imagens, vínculo com categorias).
3. Configuração do Firebase (Firestore, Auth, regras de acesso público vs. admin).
