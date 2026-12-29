<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Link extends Model
{
    use SoftDeletes;

    // user_id, click_count, dan disabled_by_admin sengaja tidak fillable.
    protected $fillable = ['original_url', 'code', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'disabled_by_admin' => 'boolean'];
    }
}