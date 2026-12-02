<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankedTask extends Model
{
    protected $table = 'ranked_tasks';

    protected $fillable = ['task', 'rank', 'impact', 'blocked', 'why'];

    protected $casts = ['blocked' => 'boolean'];
}
