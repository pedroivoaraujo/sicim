# AGENTS.md — Regras de Engenharia Agêntica Contínua (SICIM)

Este repositório segue rigorosamente as diretrizes de **Engenharia Agêntica Contínua**:

## 1. Aprendizado com os Erros (Anti-recorrência)
- Todo bugfix ou correção de erro **deve**, no mesmo turno:
  1. Gerar um **teste de blindagem (guard rail)** automatizado que reproduza o cenário de falha e garanta que ele não volte a ocorrer.
  2. Atualizar a **documentação viva** (`STATUS.md`, `HANDOFF.md` ou `docs/LESSONS_LEARNED.md`) registrando a causa raiz e a prevenção adotada.

## 2. Continuidade e Resiliência
- A memória oficial do projeto vive fora do chat, em disco:
  - `STATUS.md`: estado atual da arquitetura, serviços, testes, pendências e decisões.
  - `HANDOFF.md`: checkpoint técnico para retomada imediata caso a sessão/conexão seja interrompida.
- Todo marco concluído deve atualizar `STATUS.md` e `HANDOFF.md` antes de encerrar o turno.

## 3. Gate de Especificação (Suposição Zero)
- **Nenhuma nova feature de domínio** (ex.: CRUD Hornbostel-Sachs, CRUD Instrumentos, integração Firestore, autenticação) deve ser codificada sem antes passar pelo **Gate de Especificação**.
- Antes de implementar, validar com o usuário:
  - Modelo de dados exato (campos, tipos, validações, relacionamentos/coleções no Firebase).
  - Regras de negócio (ex.: profundidade da árvore Hornbostel-Sachs, formato do código decimal, vínculo instrumento ↔ categoria/subcategoria).
  - Contratos de API (rotas REST, payloads, códigos HTTP, paginação/filtros).
  - Requisitos de interface (fluxos de tela, permissões públicas vs. administrativas).
- Registrar a especificação aprovada em `docs/specs/` antes de escrever código de feature.
