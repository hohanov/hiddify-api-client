<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $guarded = [];

    public function getUrlAttribute()
    {
        return env('HIDDIFY_CLIENT_URL') . $this->uuid . '/#' . $this->name;
    }
}
