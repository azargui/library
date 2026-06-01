<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;
    protected $fillable = ['designation', 'description', 'prix', 'auteur', 'cover', 'type',
    'langue', 'editeur', 'categorie'];

    public function scopeWithCategorie(Builder $query, string $categorie): Builder
    {
        if ($categorie === 'all') return $query;
        return $query->where('categorie', $categorie);
    }

    public function scopeWithType(Builder $query, string $type): Builder
    {
        if ($type === '') return $query;
        return $query->where('type', $type);
    }

    public function scopeWithTags(Builder $query, array $tags): Builder
    {
        if (empty($tags)) return $query;
        foreach ($tags as $tag) {
            $query->whereHas('tags', fn($q) => $q->where('name', $tag));
        }
        return $query;
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}

