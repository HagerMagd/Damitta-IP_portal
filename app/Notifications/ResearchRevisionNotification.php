<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ResearchRevisionNotification extends Notification
{
    use Queueable;

    protected $research;
    protected $notes;

    public function __construct($research, $notes)
    {
        $this->research = $research;
        $this->notes = $notes;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Research Revision Required',
            'message' => 'Your research "' . $this->research->title .
                '" requires modifications.',
            'research_id' => $this->research->id,
            'notes' => $this->notes,
        ];
    }
}
