<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'status',
    ];

    // المشروع يتبع مستخدماً واحداً
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // المشروع يحتوي على مهام متعددة
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
