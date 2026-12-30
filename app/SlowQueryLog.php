<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SlowQueryLog extends Model
{
    protected $fillable = [
        'site',
        'sql',
        'bindings',
        'time_ms',
        'url',
        'method',
        'route_name',
        'ip',
        'logged_at',
    ];
}