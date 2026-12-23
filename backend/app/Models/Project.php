<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\IsContent;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasSlug, IsContent;

    public const CATEGORIES = ['app' => 'Web Apps', 'site' => 'Websites', 'ui' => 'UI Kits'];

    protected $guarded = ['id'];

    protected $casts = ['technologies' => 'array'];
}
