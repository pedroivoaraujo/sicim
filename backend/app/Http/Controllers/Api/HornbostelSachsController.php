<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HornbostelSachsLevel;
use App\Models\HornbostelSachsSuffix;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HornbostelSachsController extends Controller
{
    /**
     * Lista níveis da classificação (raiz, filhos de um parent_id ou busca por termo).
     */
    public function index(Request $request): JsonResponse
    {
        $query = HornbostelSachsLevel::query()
            ->withCount(['children', 'suffixes'])
            ->orderBy('code');

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        } elseif ($request->filled('parent_id')) {
            $query->where('parent_id', (int) $request->query('parent_id'));
        } else {
            $query->whereNull('parent_id');
        }

        $levels = $query->get()->map(fn (HornbostelSachsLevel $level) => [
            'id' => $level->id,
            'parent_id' => $level->parent_id,
            'code' => $level->code,
            'name' => $level->name,
            'description' => $level->description,
            'name_en' => $level->name_en,
            'description_en' => $level->description_en,
            'name_es' => $level->name_es,
            'description_es' => $level->description_es,
            'depth' => $level->depth,
            'children_count' => $level->children_count,
            'suffixes_count' => $level->suffixes_count,
        ]);

        return response()->json(['levels' => $levels]);
    }

    /**
     * Exibe um nível com ancestrais, descrição cumulativa, subníveis e sufixos (-).
     */
    public function show(HornbostelSachsLevel $level): JsonResponse
    {
        $level->load([
            'children' => fn ($q) => $q->withCount(['children', 'suffixes'])->orderBy('code'),
            'suffixes' => fn ($q) => $q->orderBy('code'),
        ]);

        $ancestors = $level->ancestors()->map(fn (HornbostelSachsLevel $ancestor) => [
            'id' => $ancestor->id,
            'code' => $ancestor->code,
            'name' => $ancestor->name,
            'description' => $ancestor->description,
        ])->values();

        return response()->json([
            'level' => [
                'id' => $level->id,
                'parent_id' => $level->parent_id,
                'code' => $level->code,
                'name' => $level->name,
                'description' => $level->description,
                'name_en' => $level->name_en,
                'description_en' => $level->description_en,
                'name_es' => $level->name_es,
                'description_es' => $level->description_es,
                'depth' => $level->depth,
                'cumulative_description' => $level->cumulativeDescription(),
                'ancestors' => $ancestors,
                'children' => $level->children->map(fn (HornbostelSachsLevel $child) => [
                    'id' => $child->id,
                    'parent_id' => $child->parent_id,
                    'code' => $child->code,
                    'name' => $child->name,
                    'description' => $child->description,
                    'name_en' => $child->name_en,
                    'description_en' => $child->description_en,
                    'name_es' => $child->name_es,
                    'description_es' => $child->description_es,
                    'depth' => $child->depth,
                    'children_count' => $child->children_count,
                    'suffixes_count' => $child->suffixes_count,
                ])->values(),
                'suffixes' => $level->suffixes->map(fn (HornbostelSachsSuffix $suffix) => [
                    'id' => $suffix->id,
                    'level_id' => $suffix->level_id,
                    'code' => $suffix->code,
                    'name' => $suffix->name,
                    'description' => $suffix->description,
                ])->values(),
            ],
        ]);
    }

    /**
     * Sugere o próximo código Hornbostel-Sachs disponível para o nível pai informado.
     */
    public function nextCode(Request $request): JsonResponse
    {
        $parentId = $request->filled('parent_id') ? (int) $request->query('parent_id') : null;

        return response()->json([
            'code' => HornbostelSachsLevel::suggestNextCode($parentId),
        ]);
    }

    /**
     * Cadastra um novo nível ou subnível Hornbostel-Sachs (Área Restrita).
     */
    public function storeLevel(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:hornbostel_sachs_levels,id'],
            'code' => ['nullable', 'string', 'max:64', 'unique:hornbostel_sachs_levels,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'name_es' => ['nullable', 'string', 'max:255'],
            'description_es' => ['nullable', 'string'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        $depth = 1;
        if ($parentId !== null) {
            $parent = HornbostelSachsLevel::findOrFail($parentId);
            $depth = $parent->depth + 1;
        }

        $code = isset($validated['code']) && trim($validated['code']) !== ''
            ? trim($validated['code'])
            : HornbostelSachsLevel::suggestNextCode($parentId);

        if (HornbostelSachsLevel::where('code', $code)->exists()) {
            throw ValidationException::withMessages([
                'code' => ["O código Hornbostel-Sachs {$code} já está em uso."],
            ]);
        }

        $level = HornbostelSachsLevel::create([
            'parent_id' => $parentId,
            'code' => $code,
            'name' => trim($validated['name']),
            'description' => trim($validated['description']),
            'name_en' => isset($validated['name_en']) ? trim($validated['name_en']) : null,
            'description_en' => isset($validated['description_en']) ? trim($validated['description_en']) : null,
            'name_es' => isset($validated['name_es']) ? trim($validated['name_es']) : null,
            'description_es' => isset($validated['description_es']) ? trim($validated['description_es']) : null,
            'depth' => $depth,
        ]);

        return response()->json([
            'level' => $this->formatLevelSummary($level),
        ], 201);
    }

    /**
     * Atualiza um nível ou subnível existente (Área Restrita).
     */
    public function updateLevel(Request $request, HornbostelSachsLevel $level): JsonResponse
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:64',
                Rule::unique('hornbostel_sachs_levels', 'code')->ignore($level->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'name_es' => ['nullable', 'string', 'max:255'],
            'description_es' => ['nullable', 'string'],
        ]);

        $level->update([
            'code' => trim($validated['code']),
            'name' => trim($validated['name']),
            'description' => trim($validated['description']),
            'name_en' => isset($validated['name_en']) ? trim($validated['name_en']) : null,
            'description_en' => isset($validated['description_en']) ? trim($validated['description_en']) : null,
            'name_es' => isset($validated['name_es']) ? trim($validated['name_es']) : null,
            'description_es' => isset($validated['description_es']) ? trim($validated['description_es']) : null,
        ]);

        return response()->json([
            'level' => $this->formatLevelSummary($level->fresh()),
        ]);
    }

    /**
     * Remove um nível caso não possua subníveis filhos (Área Restrita).
     */
    public function destroyLevel(HornbostelSachsLevel $level): JsonResponse
    {
        if ($level->children()->exists()) {
            throw ValidationException::withMessages([
                'level' => ['Não é possível remover um nível que possui subníveis cadastrados.'],
            ]);
        }

        $level->delete();

        return response()->json([
            'message' => 'Nível removido com sucesso.',
        ]);
    }

    /**
     * Cadastra um sufixo (-) vinculado a um nível (Área Restrita).
     */
    public function storeSuffix(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'level_id' => ['required', 'integer', 'exists:hornbostel_sachs_levels,id'],
            'code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $normalizedCode = HornbostelSachsSuffix::normalizeCode($validated['code']);

        $exists = HornbostelSachsSuffix::where('level_id', $validated['level_id'])
            ->where('code', $normalizedCode)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'code' => ["O sufixo {$normalizedCode} já existe neste nível."],
            ]);
        }

        $suffix = HornbostelSachsSuffix::create([
            'level_id' => $validated['level_id'],
            'code' => $normalizedCode,
            'name' => trim($validated['name']),
            'description' => trim($validated['description']),
        ]);

        return response()->json(['suffix' => $suffix], 201);
    }

    /**
     * Atualiza um sufixo (-) existente (Área Restrita).
     */
    public function updateSuffix(Request $request, HornbostelSachsSuffix $suffix): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $normalizedCode = HornbostelSachsSuffix::normalizeCode($validated['code']);

        $duplicate = HornbostelSachsSuffix::where('level_id', $suffix->level_id)
            ->where('code', $normalizedCode)
            ->where('id', '!=', $suffix->id)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'code' => ["O sufixo {$normalizedCode} já existe neste nível."],
            ]);
        }

        $suffix->update([
            'code' => $normalizedCode,
            'name' => trim($validated['name']),
            'description' => trim($validated['description']),
        ]);

        return response()->json(['suffix' => $suffix->fresh()]);
    }

    /**
     * Remove um sufixo (-) (Área Restrita).
     */
    public function destroySuffix(HornbostelSachsSuffix $suffix): JsonResponse
    {
        $suffix->delete();

        return response()->json([
            'message' => 'Sufixo removido com sucesso.',
        ]);
    }

    private function formatLevelSummary(HornbostelSachsLevel $level): array
    {
        $level->loadCount(['children', 'suffixes']);

        return [
            'id' => $level->id,
            'parent_id' => $level->parent_id,
            'code' => $level->code,
            'name' => $level->name,
            'description' => $level->description,
            'name_en' => $level->name_en,
            'description_en' => $level->description_en,
            'name_es' => $level->name_es,
            'description_es' => $level->description_es,
            'depth' => $level->depth,
            'cumulative_description' => $level->cumulativeDescription(),
            'children_count' => $level->children_count,
            'suffixes_count' => $level->suffixes_count,
        ];
    }
}
