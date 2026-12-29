<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Industry extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'status'];

    public function clients()
    {
        return $this->hasMany(Client::class);
    }
}
