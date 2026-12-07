<?php

namespace App\Http\Controllers;

use App\Models\CargoNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Menampilkan notifikasi milik pengguna yang sedang login.
     */
    public function index()
    {
        abort_unless(Auth::check(), 401);

        $notifications = CargoNotification::query()
            ->where('user_id', Auth::id())
            ->with('shipment')
            ->orderByDesc('created_at')
            ->paginate(15);

        $unreadCount = CargoNotification::query()
            ->where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(CargoNotification $notification)
    {
        abort_unless(Auth::check(), 401);

        $ownedNotification = CargoNotification::query()
            ->where('user_id', Auth::id())
            ->findOrFail($notification->id);

        if (is_null($ownedNotification->read_at)) {
            $ownedNotification->update([
                'read_at' => now(),
            ]);
        }

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sebagai sudah dibaca.'
        );
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead()
    {
        abort_unless(Auth::check(), 401);

        CargoNotification::query()
            ->where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sebagai sudah dibaca.'
        );
    }
}
