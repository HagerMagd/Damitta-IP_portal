<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ResearchResubmittedNotification extends Notification
{
    use Queueable;

    protected $research;

    public function __construct($research)
    {
        $this->research = $research;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Research Resubmitted',
            'message' => 'The student has resubmitted the research "' .
                $this->research->title .
                '" after making the requested revisions.',

            'research_id' => $this->research->id,
        ];
    }
}
