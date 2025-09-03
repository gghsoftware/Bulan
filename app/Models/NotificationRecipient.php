<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationRecipient extends Model
{
    protected $fillable = ['notification_id','user_id','service_request_id','read_at'];
    protected $casts = ['read_at' => 'datetime'];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }
}
