<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /** GET /api/user */
    public function show(Request $request): JsonResponse
    {
        return response()->json(AuthController::userToApi($request->user()));
    }

    /** PUT /api/user  (ubah nama lengkap, halaman Settings/Profile) */
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $user->name = trim($data['name']);
        $user->save();

        return response()->json(AuthController::userToApi($user));
    }

    /** GET /api/user/privacy */
    public function privacy(Request $request): JsonResponse
    {
        return response()->json(AuthController::userToApi($request->user())['privacy']);
    }

    /** PUT /api/user/privacy  (halaman Privacy Settings) */
    public function updatePrivacy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'private_profile' => ['sometimes', 'boolean'],
            'show_reviews' => ['sometimes', 'boolean'],
            'show_activity' => ['sometimes', 'boolean'],
        ]);

        $user = $request->user();
        foreach ($data as $key => $value) {
            $user->{$key} = $value;
        }
        $user->save();

        return response()->json(AuthController::userToApi($user)['privacy']);
    }

    /** GET /api/user/reviews  (review milik sendiri, halaman Profile) */
    public function reviews(Request $request): JsonResponse
    {
        $me = $request->user();

        $reviews = Review::with(['user', 'movie'])
            ->where('user_id', $me->id)
            ->latest()
            ->get()
            ->map(fn (Review $r) => $r->toApi($me->id));

        return response()->json($reviews);
    }

    /** DELETE /api/user/reviews  (Data & Privacy: hapus semua review saya) */
    public function destroyReviews(Request $request): JsonResponse
    {
        $count = Review::where('user_id', $request->user()->id)->delete();

        return response()->json(['message' => 'Your reviews were deleted.', 'deleted' => $count]);
    }

    /** GET /api/user/export  (Data & Privacy: unduh data saya) */
    public function export(Request $request): JsonResponse
    {
        $me = $request->user();

        return response()->json([
            'user' => AuthController::userToApi($me),
            'reviews' => Review::with(['user', 'movie'])
                ->where('user_id', $me->id)->get()
                ->map(fn (Review $r) => $r->toApi($me->id)),
        ]);
    }
}
