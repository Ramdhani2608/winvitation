<?php

namespace App\Http\Controllers;

use App\Models\Guestbook;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function config()
    {
        return response()->json([
            'code' => 200,
            'data' => [
                'tenor_key' => env('TENOR_KEY'),
            ],
        ]);
    }

    public function index(Request $request)
    {
        $per = (int) $request->query('per', 10);

        $guests = Guestbook::latest()
            ->take($per)
            ->get()
            ->map(function ($guest) {
                return [
                    'uuid' => $guest->uuid,
                    'own' => $guest->uuid,
                    'name' => $guest->name,
                    'comment' => $guest->comment,
                    'presence' => (bool) $guest->presence,
                    'is_presence' => (bool) $guest->presence,
                    'created_at' => $guest->created_at->format('d M Y H:i'),
                    'comments' => [],
                    'like_count' => $guest->like_count ?? 0,
                    'is_admin' => false,
                    'is_parent' => true,
                    'gif_url' => $guest->gif_url,
                    'ip' => null,
                    'user_agent' => null,
                ];
            });

        return response()->json([
            'code' => 200,
            'data' => [
                'lists' => $guests,
                'count' => Guestbook::count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'comment' => 'nullable|string|max:1000',
            'presence' => 'nullable',
            'gif_url' => 'nullable|string|max:2000',
            'gif_id' => 'nullable',
        ]);

        $gifUrl = $request->input('gif_url');

        $guest = Guestbook::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'name' => $validated['name'],
            'comment' => $validated['comment'] ?? '',
            'presence' => filter_var($validated['presence'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'gif_url' => $gifUrl,
            'like_count' => 0,
        ]);

        return response()->json([
            'code' => 201,
            'message' => 'Comment created',
            'data' => [
                'uuid' => $guest->uuid,
                'own' => $guest->uuid,
                'name' => $guest->name,
                'comment' => $guest->comment,
                'presence' => (bool) $guest->presence,
                'is_presence' => (bool) $guest->presence,
                'created_at' => $guest->created_at->format('d M Y H:i'),
                'comments' => [],
                'like_count' => $guest->like_count ?? 0,
                'is_admin' => false,
                'is_parent' => true,
                'gif_url' => $guest->gif_url,
            ],
        ], 201);
    }

    public function update(Request $request, string $uuid)
    {
        $guest = Guestbook::where('uuid', $uuid)->firstOrFail();

        $comment = $request->input('comment')
            ?? $request->input('content')
            ?? $request->input('message');

        $presence = $request->input('presence')
            ?? $request->input('is_presence');

        if ($comment !== null) {
            $guest->comment = $comment;
        }

        if ($presence !== null) {
            $guest->presence =
                $presence == 1 ||
                $presence === true ||
                $presence === 'true';
        }

        $guest->save();

        return response()->json([
            'code' => 200,
            'success' => true,
            'message' => 'Ucapan berhasil diperbarui',
            'data' => [
                'uuid' => $guest->uuid,
                'own' => $guest->uuid,
                'name' => $guest->name,
                'comment' => $guest->comment,
                'presence' => (bool) $guest->presence,
                'is_presence' => (bool) $guest->presence,
                'created_at' => $guest->created_at->format('d M Y H:i'),
                'comments' => [],
                'like_count' => $guest->like_count ?? 0,
                'is_admin' => false,
                'is_parent' => true,
                'gif_url' => $guest->gif_url,
                'ip' => null,
                'user_agent' => null,
            ],
        ]);
    }

    public function destroy(string $uuid)
    {
        $guest = Guestbook::where('uuid', $uuid)->first();

        if (!$guest) {
            return response()->json([
                'code' => 404,
                'data' => [
                    'status' => false,
                ],
            ], 404);
        }

        $guest->delete();

        return response()->json([
            'code' => 200,
            'data' => [
                'status' => true,
            ],
        ]);
    }

    public function love(string $uuid)
    {
        $guest = Guestbook::where('uuid', $uuid)->firstOrFail();

        $guest->increment('like_count');

        return response()->json([
            'code' => 200,
            'data' => [
                'uuid' => $uuid,
                'like_count' => $guest->like_count,
            ],
        ]);
    }

    public function unlove(string $uuid)
    {
        $guest = Guestbook::where('uuid', $uuid)->firstOrFail();

        if ($guest->like_count > 0) {
            $guest->decrement('like_count');
        }

        return response()->json([
            'code' => 200,
            'data' => [
                'status' => true,
                'like_count' => $guest->like_count,
            ],
        ]);
    }
}
