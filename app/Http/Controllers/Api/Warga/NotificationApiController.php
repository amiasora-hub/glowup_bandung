<?php

namespace App\Http\Controllers\Api\Warga;

use App\Http\Controllers\Controller;

class NotificationApiController extends Controller
{
    // GET /api/warga/notifications
    public function index()
    {
        $items = auth()->user()->notifications()->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }

    // POST /api/warga/notifications/{id}/read
    public function markRead(string $id)
    {
        $notif = auth()->user()->notifications()->where('id', $id)->firstOrFail();
        $notif->markAsRead();

        return response()->json([
            'status' => 'success',
            'message' => 'Notifikasi ditandai dibaca',
        ]);
    }
}
