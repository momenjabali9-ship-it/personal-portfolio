<?php

namespace App\Models;

use App\Models\Concerns\IsContent;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use IsContent;

    protected $guarded = ['id'];
}
