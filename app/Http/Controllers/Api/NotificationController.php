<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /** GET /api/notifications  (halaman Notifications) */
    public function index(): JsonResponse
    {
        return response()->json(
            AppNotification::latest()->get()->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'created_at' => $n->created_at?->toIso8601String(),
            ])
        );
    }
}
