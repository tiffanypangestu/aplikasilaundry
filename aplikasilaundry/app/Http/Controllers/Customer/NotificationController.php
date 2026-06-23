<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Get counts for tabs
        $totalCount = $user->notifications()->count();
        $unreadCount = $user->notifications()->unread()->count();

        $tab = $request->get('tab', 'all'); // 'all' or 'unread'

        $query = $user->notifications();

        if ($tab === 'unread') {
            $query->unread();
        }

        $perPage = (int) $request->get('per_page', 8);

        $notifications = $query->latest()
            ->paginate($perPage)
            ->appends($request->only(['tab', 'per_page']));

        return view('customer.notifications', compact('notifications', 'totalCount', 'unreadCount', 'tab'));
    }

    public function markAllRead()
    {
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id === Auth::id()) {
            $notification->update(['is_read' => true]);
        }
        return back();
    }

    public function destroy(Notification $notification)
    {
        if ($notification->user_id === Auth::id()) {
            $notification->delete();
        }
        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}
