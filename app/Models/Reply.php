<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Reply extends Model
{
    use HasFactory;

    protected $fillable = [
        'thread_id',
        'body',
        'device_uuid',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::created(function ($reply) {
            $reply->thread->updateRepliesCount();
        });

        static::deleted(function ($reply) {
            $reply->thread->updateRepliesCount();
        });
    }

    public function thread(): BelongsTo
    {
        return $this->belongsTo(Thread::class);
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
