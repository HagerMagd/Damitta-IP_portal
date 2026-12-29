<?php
namespace App\Http\Controllers\Dashboard\Executive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        $researchId = $notification->data['research_id'] ?? null;

        if ($researchId) {
            return redirect()->route('executive.researches.show', $researchId);
        }

        return redirect()->route('executive.index');
    }

    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications
            ->markAsRead();

        return redirect()
            ->back()
            ->with('success', 'All notifications marked as read.');
    }
}
