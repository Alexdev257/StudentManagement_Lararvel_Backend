<?php
namespace App\Listeners;

use App\Events\StudentEnrolledEvent;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendWelcomeEmailListener implements ShouldQueue
{
    public function handle(StudentEnrolledEvent $event): void
    {
        // Simulate sending a welcome email
        \Log::info("Welcome email sent to student ID: " . $event->enrollment->student_id);
    }
}
