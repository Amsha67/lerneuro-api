<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'test_session_id', 'user_id', 'test_id',
        'score', 'score_max', 'niveau', 'message', 'specialiste', 'passed_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function session()
    {
        return $this->belongsTo(TestSession::class);
    }
}