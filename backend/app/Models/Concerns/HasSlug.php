<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Gives a new record a unique slug and never changes it, so shared links keep working. */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function (self $model) {
            if ($model->slug) {
                return;
            }

            $base = Str::slug($model->title) ?: Str::lower(Str::random(8));
            $slug = $base;

            for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
                $slug = "{$base}-{$i}";
            }

            $model->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
