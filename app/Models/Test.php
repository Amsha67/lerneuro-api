<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'slug', 'title', 'description', 'domaine', 'icon', 'color', 'source'
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function sessions()
    {
        return $this->hasMany(TestSession::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}