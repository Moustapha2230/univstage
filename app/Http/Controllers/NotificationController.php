<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /** Marque une notification comme lue puis ouvre son lien. */
    public function ouvrir(string $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? route('notifications.index'));
    }

    public function toutLire()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', __('Toutes les notifications sont marquées comme lues.'));
    }
}
