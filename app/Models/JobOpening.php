<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class JobOpening extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /** Published and not past the application deadline. */
    public function scopeOpen(Builder $q): Builder
    {
        return $q->where('is_published', true)
            ->where(fn ($w) => $w->whereNull('deadline')->orWhereDate('deadline', '>=', now()->toDateString()));
    }

    public function isClosed(): bool
    {
        return $this->deadline && $this->deadline->endOfDay()->isPast();
    }
}
