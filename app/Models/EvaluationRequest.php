<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationRequest extends Model
{
    public const STATUS_START_REQUESTED = 'start_requested';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_FINISH_REQUESTED = 'finish_requested';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'student_user_id',
        'evaluation_name',
        'status',
        'start_requested_at',
        'authorized_by_user_id',
        'authorized_at',
        'finish_requested_at',
        'final_grade',
        'finalized_by_user_id',
        'completed_at',
    ];

    protected $casts = [
        'start_requested_at' => 'datetime',
        'authorized_at' => 'datetime',
        'finish_requested_at' => 'datetime',
        'completed_at' => 'datetime',
        'final_grade' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function authorizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'authorized_by_user_id');
    }

    public function finalizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by_user_id');
    }
}
