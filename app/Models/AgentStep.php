<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentStep extends Model
{
    protected $fillable = [
        'agent_run_id',
        'tool_name',
        'arguments',
        'result',
        'status',
        'sequence'
    ];

    public function agentRun()
    {
        return $this->belongsTo(AgentRun::class);
    }
}
