<?php

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\LeaveRequest;

class NewLeaveRequest implements ShouldBroadcast
{
    public $leave;

    public function __construct(LeaveRequest $leave)
    {
        $this->leave = $leave;
    }

    public function broadcastOn()
    {
        return new Channel('teacher-leaves'); // or PrivateChannel
    }

    public function broadcastAs()
    {
        return 'new-leave-request';
    }
}
