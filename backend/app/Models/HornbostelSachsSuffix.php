<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HornbostelSachsSuffix extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_id',
        'code',
        'name',
        'description',
    ];

    public function level(): BelongsTo
    {
        return $this->belongsTo(HornbostelSachsLevel::class, 'level_id');
    }

    /**
     * Garante que o código do sufixo sempre inicie com "-".
     */
    public static function normalizeCode(string $code): string
    {
        $trimmed = trim($code);

        return str_starts_with($trimmed, '-') ? $trimmed : '-'.$trimmed;
    }
}
