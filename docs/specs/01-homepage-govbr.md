# Especificação 01 — Página Inicial do SICIM (GovBR-DS + MVIM + MIMO)

**Data:** 2026-12-22
**Status:** Implementação inicial solicitada pelo usuário

## 1. Referências Visuais e Normativas
- **Design System:** Padrão Digital de Governo (`@govbr-ds/core` + Font Awesome + tipografia `Rawline`).
- **Referência de Catálogo Nacional:** Museu Virtual de Instrumentos Musicais (MVIM) — organização organológica, fichas catalográficas e linguagem educativa em português.
- **Referência Taxonômica Internacional:** Musical Instrument Museums Online (MIMO) — adoção das 5 grandes classes Hornbostel-Sachs (revisão 2011: `1` Idiofones, `2` Membranofones, `3` Cordofones, `4` Aerofones, `5` Eletrofones).

## 2. Estrutura da Página Inicial (`/`)
1. **Acessibilidade e Cabeçalho (`AppHeader.vue`):**
   - Barra de acessibilidade com link de salto (`#conteudo-principal`) e alternância de **Alto Contraste** (eMAG/GovBR-DS).
   - `br-header` com identidade **SICIM**, navegação principal (`Início`, `Classificação Hornbostel-Sachs`, `Catálogo de Instrumentos`, `Área Restrita`) e busca global.
2. **Hero Organológico + Busca:**
   - Apresentação do SICIM e campo de busca por nome do instrumento, código Hornbostel-Sachs ou família acústica, com atalhos de consulta rápida.
3. **Exploração pelas 5 Grandes Classes Hornbostel-Sachs:**
   - Cards com código decimal (`1` a `5`), título, definição acústica e exemplos representativos.
4. **Vitrine de Instrumentos em Destaque (Catálogo Demonstrativo):**
   - Filtro interativo por grande classe + termo de busca.
   - Cards com código Hornbostel-Sachs (`br-tag`), origem, descrição resumida e visualização de detalhes em modal acessível.
   - Dados estáticos de demonstração até a aprovação do Gate de Especificação do Firebase/Laravel.
5. **Módulos de Gestão do Sistema:**
   - Cards de acesso para **Cadastro de Categorias/Subcategorias Hornbostel-Sachs** e **Cadastro de Instrumentos Musicais** (rotas preparadas no Vue Router).
6. **Rodapé Institucional (`AppFooter.vue`):**
   - `br-footer` com links de navegação, referências (GovBR-DS, MVIM, MIMO) e informações do projeto.
