# Concepção do SICIM (Resumo do Capítulo Base)

**Fonte:** *O Sicim: Uma aplicação tecnológica para uma melhor classificação organológica* (Pedro Ivo Araújo).

## 1. Objetivo do Sistema
- Ferramenta pedagógica e técnica em **português brasileiro** para auxiliar na identificação, descrição e classificação organológica de instrumentos musicais (tanto em fontes visuais/iconográficas quanto instrumentos reais), usando a taxonomia **Hornbostel-Sachs (1914)** e ampliações posteriores (como MIMO).

## 2. Regras de Negócio Identificadas no Artigo
1. **Árvore Multinível Hornbostel-Sachs:**
   - Estrutura decimal hierárquica (`1`, `11`, `111`, `111.2`, etc.).
   - Ao cadastrar um **novo nível**, o **Código H-S** é preenchido automaticamente a partir do nível pai; o usuário informa o nome da categoria, a descrição organológica e eventuais vínculos.
   - **Descrição Organológica Cumulativa:** ao descer nos subníveis, a descrição organológica é ampliada cumulativamente com as definições dos níveis superiores.
   - **Propagação Hierárquica de Instrumentos:** um instrumento classificado em um subnível é associado também aos níveis superiores; ao desvincular de um subnível, remove-se apenas dos subníveis inferiores.
2. **Sufixos (`-`) e Classificações Múltiplas (`+`):**
   - **Sufixos (`-`):** permitem registrar características complementares que não pertencem à estrutura física padrão ou não são comuns (ex.: `-71`).
   - **Múltiplas classificações (`+`):** um mesmo instrumento pode receber mais de uma classificação H-S (botão *Acrescentar*), concatenando os códigos com `+` e incluindo na descrição `"Este instrumento também é: ..."`.
3. **Fluxo de Classificação Assistida:**
   - Na catalogação de um instrumento, o usuário navega pela árvore de descrições até o nível conhecido/desejado; o sistema preenche automaticamente `Código Hornbostel-Sachs` e `Descrição Organológica`.

## 3. Pendências para o Gate de Especificação (Suposição Zero)
Antes de codificar o backend (Laravel 13 + PostgreSQL 19) e os CRUDs da `Área Restrita`:
- Confirmar o modelo relacional exato no PostgreSQL 19 (`hornbostel_sachs_levels`, `hornbostel_sachs_suffixes`, `instruments`, tabelas pivô para múltiplas classificações e propagação hierárquica).
- Confirmar campos adicionais do instrumento (ex.: nome, nomes alternativos, descrição, detalhes técnicos, origem, imagens/mídia).
- Confirmar método de autenticação da `Área Restrita` (ex.: Laravel Sanctum + tabela `users` no PostgreSQL 19).
