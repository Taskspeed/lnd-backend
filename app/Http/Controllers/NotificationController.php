<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponseTrait;

    public function index(Request $request)
    {
        $notifications = Auth::user()
            ->notifications()      // pinakabago muna ang order
            ->paginate(10)         // fixed 10 kada page, hindi na mababago ng client
            ->withQueryString();

        return $this->successMessage($notifications, 'Success', 200);
    }

    public function markAsRead(string $id)
    {
        Auth::user()->notifications()->where('id', $id)->first()?->markAsRead();
        return $this->successMessage(null, 'Marked as read', 200);
    }

    // OPTIONAL: para sa unread badge, hindi kailangang i-load ang lahat
    public function unreadCount()
    {
        return $this->successMessage(
            ['unread_count' => Auth::user()->unreadNotifications()->count()],
            'Success',
            200
        );
    }

  public function ermsNotification(string $controlNo)
{
    $notifications = DatabaseNotification::query()
        ->where('notifiable_id', $controlNo)
        ->latest()
        ->paginate(10)          // fixed 10 kada page
        ->withQueryString();

    return $this->successMessage($notifications, 'Success', 200);
}

public function ermsMarkAsRead(string $controlNo, string $id)
{
    DatabaseNotification::query()
        ->where('notifiable_id', $controlNo)   // para sa may-ari lang
        ->where('id', $id)
        ->first()
        ?->markAsRead();

    return $this->successMessage(null, 'Marked as read', 200);
}

public function ermsUnreadCount(string $controlNo)
{
    return $this->successMessage(
        [
            'unread_count' => DatabaseNotification::query()
                ->where('notifiable_id', $controlNo)
                ->whereNull('read_at')
                ->count(),
        ],
        'Success',
        200
    );
}
}
