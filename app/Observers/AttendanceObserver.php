<?php

namespace App\Observers;

use App\Models\Attendance;

class AttendanceObserver
{
    public function created(Attendance $attendance): void
    {
        // Observer simplifié — blockchain supprimée
    }

    public function updated(Attendance $attendance): void
    {
        // Observer simplifié — blockchain supprimée
    }
}