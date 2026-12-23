<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\IsContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasSlug, IsContent;

    protected $guarded = ['id'];

    public function minutes(): int
    {
        return max(1, (int) ceil(count(preg_split('/\s+/u', trim((string) $this->body))) / 200));
    }

    public function html(): string
    {
        return Str::markdown((string) $this->body, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }
}
