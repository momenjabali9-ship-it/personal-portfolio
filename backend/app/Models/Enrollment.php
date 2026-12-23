<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Enrollment extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['activated_at' => 'datetime', 'amount' => 'decimal:2'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function completedLessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /** Safe to call twice: Stripe may deliver the same event more than once. */
    public function activate(?float $amount = null): void
    {
        if (! $this->isActive()) {
            $this->update(['status' => 'active', 'activated_at' => now(), 'amount' => $amount ?? $this->amount]);
        }
    }

    public function progress(): int
    {
        $total = $this->course->lessons->count();

        return $total ? (int) round($this->completedLessons->count() / $total * 100) : 0;
    }
}
