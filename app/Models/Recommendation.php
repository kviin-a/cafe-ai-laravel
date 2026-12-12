<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $fillable = [
        'agent_run_id',
        'user_id',
        'recommendation_type',
        'title',
        'description',
        'priority',
        'status'
    ];

    public function agentRun()
    {
        return $this->belongsTo(AgentRun::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class);
    }
}
