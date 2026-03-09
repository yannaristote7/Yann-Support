<?php





namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class NotificationController extends Controller
{
    public function markAllRead()
    {
        /** @var User $user */
        $user = auth::user();

        if ($user && $user->unreadNotifications->count()) {
            $user->unreadNotifications->each->markAsRead();
        }

        return back()->with('success', 'Notifications marquées comme lues.');
    }
}
