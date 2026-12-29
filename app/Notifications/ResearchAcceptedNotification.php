<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ResearchAcceptedNotification extends Notification
{
    use Queueable;

    protected $research;
    protected $committee;

    public function __construct($research, $committee)
    {
        $this->research = $research;
        $this->committee = $committee;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Research Accepted',
            'message' => 'Your research "' . $this->research->title .
                '" has been accepted by the Executive Office and forwarded to ' .
                $this->committee->name . ' Committee.',
            'research_id' => $this->research->id,
            'committee_name' => $this->committee->name,
        ];
    }
}
