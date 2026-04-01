<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'link_id',
        'ip',
        'user_agent',
    ];

    public function link()
    {
        return $this->belongsTo(Link::class);
    }
}
