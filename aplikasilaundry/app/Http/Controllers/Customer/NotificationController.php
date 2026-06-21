<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(10);
        
        // Mark all as read when visiting the page
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);

        return view('customer.notifications', compact('notifications'));
    }
}
