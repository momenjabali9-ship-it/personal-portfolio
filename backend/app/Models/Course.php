<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\IsContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasSlug, IsContent;

    protected $guarded = ['id'];

    protected $casts = ['price' => 'decimal:2'];

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position')->orderBy('id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function isFree(): bool
    {
        return (float) $this->price <= 0;
    }

    public function priceInCents(): int
    {
        return (int) round((float) $this->price * 100);
    }

    public function priceLabel(): string
    {
        return $this->isFree() ? 'Free' : '$'.rtrim(rtrim(number_format((float) $this->price, 2), '0'), '.');
    }
}
