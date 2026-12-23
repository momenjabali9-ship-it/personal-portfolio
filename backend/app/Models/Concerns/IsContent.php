<?php

namespace App\Models\Concerns;

use App\Support\Theme;
use Illuminate\Database\Eloquent\Builder;

/** Content the owner can order, hide and colour from the dashboard. */
trait IsContent
{
    public function initializeIsContent(): void
    {
        $this->mergeCasts(['is_published' => 'boolean', 'position' => 'integer']);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    public function look(string $part): string
    {
        return Theme::get($this->theme, $part);
    }
}
