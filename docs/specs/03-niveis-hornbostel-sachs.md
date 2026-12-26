# Especificação 03 — Níveis, Subníveis, Descrições Cumulativas e Sufixos (-) Hornbostel-Sachs

**Data:** 2026-12-25
**Status:** Aprovada pelo usuário

## 1. Modelo de Dados (PostgreSQL 19)
### `hornbostel_sachs_levels`
- `id`: bigserial PK
- `parent_id`: bigint nullable FK -> `hornbostel_sachs_levels(id)`
- `code`: varchar(64) unique not null (ex.: `1`, `11`, `112.24`)
- `name`: varchar(255) not null
- `description`: text not null (descrição organológica específica deste nível)
- `depth`: integer not null default 1
- `created_at`, `updated_at`

### `hornbostel_sachs_suffixes`
- `id`: bigserial PK
- `level_id`: bigint nullable FK -> `hornbostel_sachs_levels(id)` (cascade on delete)
- `code`: varchar(32) not null (normalizado com prefixo `-`, ex.: `-71`)
- `name`: varchar(255) not null
- `description`: text not null
- `created_at`, `updated_at`

## 2. Regras de Negócio
1. **Código H-S Automático:** Ao adicionar um subnível sob `parent_id`, o sistema sugere o próximo código decimal disponível seguindo a convenção de Dewey/Hornbostel-Sachs (ponto a cada 3 dígitos: `111` -> `111.1`, `111.2`; `1` -> `11`, `12`).
2. **Descrição Organológica Cumulativa:** Calculada dinamicamente da classe raiz até o nível atual, concatenando as descrições dos ancestrais e do nível corrente. Alterar a descrição de um nível pai reflete automaticamente em todos os subníveis.
3. **Proteção de Remoção:** Um nível que possua subníveis filhos não pode ser removido diretamente (retorna HTTP `422`), evitando perda acidental de subárvores.
4. **Sufixos (`-`):** Sempre armazenados com prefixo `-`, vinculados a um nível (ou globais quando `level_id` for nulo), com CRUD completo na Área Restrita.

## 3. Endpoints REST
- **Públicos:**
  - `GET /api/classification/levels` (lista níveis por `parent_id` ou raiz quando omitido; `?search=` para busca por código/nome)
  - `GET /api/classification/levels/{level}` (detalhe do nível, ancestrais, `cumulative_description`, `children`, `suffixes`)
- **Área Restrita (`auth:sanctum`):**
  - `GET /api/admin/classification/levels/next-code?parent_id=...`
  - `POST /api/admin/classification/levels`
  - `PUT /api/admin/classification/levels/{level}`
  - `DELETE /api/admin/classification/levels/{level}`
  - `POST /api/admin/classification/suffixes`
  - `PUT /api/admin/classification/suffixes/{suffix}`
  - `DELETE /api/admin/classification/suffixes/{suffix}`
