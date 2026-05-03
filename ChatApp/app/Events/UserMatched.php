<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserMatched implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $chatId;
    public $partnerId;

    public function __construct($chatId, $partnerId)
    {
        $this->chatId = $chatId;
        $this->partnerId = $partnerId;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->partnerId),
        ];
    }
}
