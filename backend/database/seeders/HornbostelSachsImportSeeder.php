<?php

namespace Database\Seeders;

use App\Models\HornbostelSachsLevel;
use Illuminate\Database\Seeder;

class HornbostelSachsImportSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/hornbostel_sachs_import.json');
        $items = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        // Ordena por comprimento do código para garantir que pais existam antes dos filhos
        usort($items, static fn (array $a, array $b): int => strlen($a['code']) <=> strlen($b['code']) ?: strcmp($a['code'], $b['code']));

        $codeToModel = HornbostelSachsLevel::all()->keyBy('code')->all();

        foreach ($items as $item) {
            $code = trim((string) $item['code']);
            if ($code === '') {
                continue;
            }

            $parent = $this->resolveParent($code, $codeToModel);
            $parentId = $parent?->id;
            $depth = $parent ? ($parent->depth + 1) : 1;

            $nameEn = $this->cleanWrap($item['name_en'] ?? '');
            $descEn = $this->cleanWrap($item['desc_en'] ?? '');
            $nameEs = $this->cleanWrap($item['name_es'] ?? '');
            $descEs = $this->cleanWrap($item['desc_es'] ?? '');
            $namePtOp = $this->cleanWrap($item['name_pt_op'] ?? '');
            $descPtOp = $this->cleanWrap($item['desc_pt_op'] ?? '');

            $existing = $codeToModel[$code] ?? null;

            if ($existing !== null) {
                // Preserva o nome/descrição em português já curado (A&S), preenchendo EN/ES
                $existing->update([
                    'name_en' => $nameEn ?: $existing->name_en,
                    'description_en' => $descEn ?: $existing->description_en,
                    'name_es' => $nameEs ?: $existing->name_es,
                    'description_es' => $descEs ?: $existing->description_es,
                ]);
                continue;
            }

            $namePt = $namePtOp ?: ($nameEn ? "[Revisar PT] {$nameEn}" : ($nameEs ? "[Revisar PT] {$nameEs}" : "Categoria {$code} (Revisar)"));
            $descPt = $descPtOp ?: ($descEn ?: ($descEs ?: 'Pendente de revisão.'));

            $created = HornbostelSachsLevel::create([
                'parent_id' => $parentId,
                'code' => $code,
                'name' => mb_substr($namePt, 0, 255),
                'description' => $descPt,
                'name_en' => $nameEn ? mb_substr($nameEn, 0, 255) : null,
                'description_en' => $descEn ?: null,
                'name_es' => $nameEs ? mb_substr($nameEs, 0, 255) : null,
                'description_es' => $descEs ?: null,
                'depth' => $depth,
            ]);

            $codeToModel[$code] = $created;
        }
    }

    /**
     * Encontra o ancestral mais próximo removendo dígitos/pontos da direita para a esquerda.
     *
     * @param  array<string, HornbostelSachsLevel>  $codeToModel
     */
    private function resolveParent(string $code, array $codeToModel): ?HornbostelSachsLevel
    {
        $candidate = $code;
        while (strlen($candidate) > 1) {
            $candidate = substr($candidate, 0, -1);
            $candidate = rtrim($candidate, '.');
            if ($candidate !== '' && isset($codeToModel[$candidate])) {
                return $codeToModel[$candidate];
            }
        }

        return null;
    }

    private function cleanWrap(string $value): string
    {
        $trimmed = trim($value);
        // Corrige quebras típicas de coluna estreita como "Membranophone s" -> "Membranophones"
        $trimmed = preg_replace('/\b([A-Za-zÀ-ÿ]{4,})\s+(s|es)\b/u', '$1$2', $trimmed) ?? $trimmed;

        return $trimmed;
    }
}
