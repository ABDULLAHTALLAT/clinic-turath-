<?php

namespace App\Http\Controllers;

use App\Models\ClinicNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = ClinicNotification::latest('id')->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function read(ClinicNotification $notification)
    {
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        return $notification->url ? redirect($notification->url) : back();
    }

    public function readAll()
    {
        ClinicNotification::whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', t('تم تحديد كل الإشعارات كمقروءة'));
    }

    public function clear()
    {
        ClinicNotification::whereNotNull('read_at')->delete();

        return back()->with('success', t('تم حذف الإشعارات المقروءة'));
    }
}
