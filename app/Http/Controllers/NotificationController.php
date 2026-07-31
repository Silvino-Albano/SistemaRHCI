<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /** Pájina kompletu — "Hotu-hotu Notifikasaun" */
    public function index(Request $request)
    {
        $employeeId = $request->user()->employee_id;

        $notifications = Notification::where('recipient_id', $employeeId)
            ->orderByDesc('created_at')
            ->paginate(20);

        $unreadCount = Notification::where('recipient_id', $employeeId)
            ->where('is_read', false)
            ->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /** AJAX — dropdown iha topbar (latest 8 + total unread) */
    public function recent(Request $request)
    {
        $employeeId = $request->user()->employee_id;

        $notifications = Notification::where('recipient_id', $employeeId)
            ->orderByDesc('created_at')
            ->limit(8)
            ->get()
            ->map(fn ($n) => [
                'id'        => $n->id,
                'title'     => $n->title,
                'message'   => $n->message,
                'is_read'   => $n->is_read,
                'time_ago'  => $n->created_at->diffForHumans(),
                'link'      => $n->linkUrl() ?? route('notifications.index'),
                'icon'      => $n->iconClass(),
            ]);

        $unreadCount = Notification::where('recipient_id', $employeeId)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    /** Marka notifikasaun IDA nu'udar lidu, depois redireta ba destinu */
    public function markAsRead(Request $request, Notification $notification)
    {
        abort_unless($notification->recipient_id === $request->user()->employee_id, 403);

        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'ok']);
        }

        return redirect($notification->linkUrl() ?? route('notifications.index'));
    }

    /** Marka HOTU-HOTU notifikasaun (user login) nu'udar lidu */
    public function markAllRead(Request $request)
    {
        Notification::where('recipient_id', $request->user()->employee_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'ok']);
        }

        return back()->with('status', 'Hotu-hotu notifikasaun marka nu\'udar lidu.');
    }
}
