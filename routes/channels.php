<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('teacher-leaves', function ($user) {
    return true; // or add authentication logic if needed
});
