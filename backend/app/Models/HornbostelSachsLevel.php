<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class HornbostelSachsLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'code',
        'name',
        'description',
        'name_en',
        'description_en',
        'name_es',
        'description_es',
        'depth',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('code');
    }

    public function suffixes(): HasMany
    {
        return $this->hasMany(HornbostelSachsSuffix::class, 'level_id')->orderBy('code');
    }

    /**
     * Retorna a cadeia de ancestrais da raiz até o pai imediato.
     *
     * @return Collection<int, self>
     */
    public function ancestors(): Collection
    {
        $chain = collect();
        $visited = [$this->id];
        $current = $this->parent;

        while ($current !== null && ! in_array($current->id, $visited, true)) {
            $chain->prepend($current);
            $visited[] = $current->id;
            $current = $current->parent;
        }

        return $chain;
    }

    /**
     * Calcula a descrição organológica cumulativa da raiz até este nível.
     */
    public function cumulativeDescription(): string
    {
        return $this->ancestors()
            ->push($this)
            ->pluck('description')
            ->filter()
            ->implode("\n");
    }

    /**
     * Sugere o próximo código Hornbostel-Sachs disponível para um nível pai.
     */
    public static function suggestNextCode(?int $parentId): string
    {
        if ($parentId === null) {
            $existing = self::whereNull('parent_id')->pluck('code')->all();
            $next = 1;
            while (in_array((string) $next, $existing, true)) {
                $next++;
            }

            return (string) $next;
        }

        $parent = self::findOrFail($parentId);
        $existing = self::where('parent_id', $parentId)->pluck('code')->all();

        $digitsOnly = str_replace('.', '', $parent->code);
        $separator = (strlen($digitsOnly) > 0 && strlen($digitsOnly) % 3 === 0) ? '.' : '';

        $digit = 1;
        while (in_array($parent->code.$separator.$digit, $existing, true)) {
            $digit++;
        }

        return $parent->code.$separator.$digit;
    }
}
