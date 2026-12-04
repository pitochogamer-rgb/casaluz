<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'produtos';

    protected $fillable = [
        'categoria_id',
        'nome',
        'slug',
        'descricao_curta',
        'descricao',
        'preco',
        'stock',
        'marca',
        'potencia_w',
        'temperatura_cor_k',
        'casquilho',
        'voltagem',
        'imagem_url',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Cada produto pertence a uma categoria (lado N da relação 1:N).
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function encomendaItens(): HasMany
    {
        return $this->hasMany(EncomendaItem::class, 'produto_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImagemAttribute(): string
    {
        if ($this->imagem_url) {
            return Str::startsWith($this->imagem_url, ['http://', 'https://'])
                ? $this->imagem_url
                : asset($this->imagem_url);
        }

        return asset('img/sem-imagem.svg');
    }

    public function scopeDisponiveis(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    public function scopePesquisa(Builder $query, ?string $termo): Builder
    {
        return $query->when($termo, function (Builder $q) use ($termo) {
            $q->where(function (Builder $sub) use ($termo) {
                $sub->where('nome', 'like', "%{$termo}%")
                    ->orWhere('marca', 'like', "%{$termo}%")
                    ->orWhere('descricao_curta', 'like', "%{$termo}%");
            });
        });
    }

    public static function gerarSlug(string $nome, ?int $ignorarId = null): string
    {
        $base = Str::slug($nome);
        $slug = $base;
        $contador = 2;

        while (static::where('slug', $slug)->when($ignorarId, fn ($q) => $q->whereKeyNot($ignorarId))->exists()) {
            $slug = $base.'-'.$contador++;
        }

        return $slug;
    }
}
