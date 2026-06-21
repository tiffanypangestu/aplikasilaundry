<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get counts for tabs
        $totalCount = $user->notifications()->count();
        $unreadCount = $user->notifications()->where('is_read', false)->count();

        $tab = $request->get('tab', 'all'); // 'all' or 'unread'
        $type = $request->get('type', ''); // type filter keyword

        $query = $user->notifications();

        if ($tab === 'unread') {
            $query->where('is_read', false);
        }

        if ($type !== '') {
            $typeMap = [
                'pesanan_masuk'    => 'Pesanan Baru Masuk',
                'pickup'           => 'Pickup Masuk',
                'proses_laundry'   => 'Laundry Diproses',
                'perubahan_status' => 'Perubahan Status',
                'selesai'          => 'Laundry Selesai',
                'pembayaran'       => 'Pembayaran Dikonfirmasi',
            ];
            if (isset($typeMap[$type])) {
                $query->where('title', $typeMap[$type]);
            }
        }

        $perPage = (int) $request->get('per_page', 6);

        $notifications = $query->latest()
            ->paginate($perPage)
            ->appends($request->only(['tab', 'type', 'per_page']));

        return view('employee.notifications.index', compact('notifications', 'totalCount', 'unreadCount', 'tab', 'type'));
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
