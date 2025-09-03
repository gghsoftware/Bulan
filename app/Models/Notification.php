<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Notification extends Model
{
    public $incrementing = false;   // UUID string
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'title',
        'date',
        'description',
        'image_path',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class, 'notification_id');
    }
}
