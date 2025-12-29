<?php
namespace App\Events;

use App\Models\LeaveRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class TeacherLeaveRequested implements ShouldBroadcast
{
    use SerializesModels;

    public $leave;

    public function __construct(LeaveRequest $leave)
    {
        $this->leave = $leave->load('teacher');
    }

    public function broadcastOn()
    {
        return new Channel('teacher-leaves');
    }

    public function broadcastAs()
    {
        return 'new-leave-request';
    }
}
