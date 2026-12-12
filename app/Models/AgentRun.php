<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentRun extends Model
{
    protected $fillable = [
        'user_id',
        'trigger_type',
        'prompt',
        'model',
        'status',
        'final_response',
        'started_at',
        'finished_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function steps()
    {
        return $this->hasMany(AgentStep::class);
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }
}
