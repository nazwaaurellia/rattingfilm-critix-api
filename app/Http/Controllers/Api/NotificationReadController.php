<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class NotificationReadController extends Controller
{
    public function update(int $id)
    {
        $updated = DB::table('app_notifications')
            ->where('id', $id)
            ->update(['read_at' => now()]);

        if (! $updated) {
            return response()->json(['message' => 'Notifikasi tidak ditemukan.'], 404);
        }

        return response()->json(DB::table('app_notifications')->where('id', $id)->first());
    }
}
