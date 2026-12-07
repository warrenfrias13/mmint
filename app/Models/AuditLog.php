<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'batch_id',
        'user_id',
        'user_name',
        'action',
        'actionable_type',
        'actionable_id',
        'target_type',
        'target_id',
        'model_type',
        'model_id',
        'fields',
        'original',
        'changes',
        'status',
        'exception',
    ];
}
