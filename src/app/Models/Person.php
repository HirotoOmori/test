<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $fillable = ['name', 'age', 'from'];

    public function greetings()
    {
        return $this->hasMany(Greeting::class);
    }
}
