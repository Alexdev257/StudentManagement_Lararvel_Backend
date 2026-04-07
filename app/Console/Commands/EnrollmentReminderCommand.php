<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;

class EnrollmentReminderCommand extends Command
{
    protected $signature = 'enrollment:remind';
    protected $description = 'Send reminder emails to students about their enrollments';

    public function handle()
    {
        // Simulate sending reminders
        $this->info("Reminders sent successfully!");
    }
}
