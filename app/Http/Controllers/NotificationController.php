<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\NotificationRecipient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = NotificationRecipient::with('notification')
            ->where('user_id', Auth::id())
            ->latest('created_at')
            ->paginate(10);

        return view('client.notifications', compact('notifications'));
    }

    public function show(int $id): View
    {
        $recipient = NotificationRecipient::with('notification')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (is_null($recipient->read_at)) {
            $recipient->update(['read_at' => now()]);
        }

        return view('client.show_notification', compact('recipient'));
    }

    public function markAllRead(): RedirectResponse
    {
        NotificationRecipient::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
