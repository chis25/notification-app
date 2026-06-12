<?php

namespace App\Models;

use App\Enums\Channel;
use App\Enums\Priority;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'channel', 'text', 'priority', 'status', 'status_message', 'retry_count'])]
class Notification extends Model
{

    protected $casts = [
        'channel' => Channel::class,
        'status' => Status::class,
        'priority' => Priority::class,
    ];

    public function setStatus(Status $status, string $status_message = ''): void
    {
        $this->update(['status' => $status, 'status_message' => $status_message]);
    }

    public function incrementRetry(): void
    {
        $this->increment('retry_count');
    }
}
