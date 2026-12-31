<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // 1. GET /api/media -> Index + Search Judul dengan Eager Loading
    public function index(Request $request)
    {
        $query = Media::with('users')->latest();

        // Filter pencarian berdasarkan judul (?judul=... atau ?search=...)
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        } elseif ($request->filled('judul')) {
            $query->where('judul', 'like', '%' . $request->judul . '%');
        }

        return MediaResource::collection($query->get());
    }

    // 2. POST /api/creator/media -> Store + Upload Poster (Status 201)
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $media = Media::create($data);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke katalog FlipPlay!',
            'data'    => new MediaResource($media),
        ], 201);
    }

    // 3. GET /api/media/{id} -> Show dengan Eager Loading (Status 200 / 404)
    public function show($id)
    {
        $media = Media::with('users')->find($id);

        if (!$media) {
            return response()->json(['message' => 'Media tidak ditemukan'], 404);
        }

        return new MediaResource($media);
    }

    // 4. PUT/PATCH /api/creator/media/{id} -> Update + Ganti Poster (Status 200 / 404)
    public function update(UpdateMediaRequest $request, $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json(['message' => 'Media tidak ditemukan'], 404);
        }

        $data = $request->validated();

        if ($request->hasFile('poster')) {
            // Hapus poster lama jika ada
            if ($media->poster && Storage::disk('public')->exists($media->poster)) {
                Storage::disk('public')->delete($media->poster);
            }

            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $media->update($data);

        return response()->json([
            'message' => 'Data media berhasil diperbarui!',
            'data'    => new MediaResource($media),
        ]);
    }

    // 5. DELETE /api/creator/media/{id} -> Destroy + Hapus Poster (Status 200 / 404)
    public function destroy($id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json(['message' => 'Media tidak ditemukan'], 404);
        }

        // Hapus file poster dari storage jika ada
        if ($media->poster && Storage::disk('public')->exists($media->poster)) {
            Storage::disk('public')->delete($media->poster);
        }

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari katalog.',
        ]);
    }

    // 6. Custom Action: Attach relasi Many-to-Many (dengan cek 409 Conflict)
    public function tambahKoleksi(Request $request, $userId)
    {
        $request->validate([
            'media_id'      => 'required|exists:media,id',
            'status_tonton' => 'nullable|in:watchlist,sedang_ditonton,selesai',
        ]);

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        // Cek apakah media sudah ada di koleksi user -> return 409 Conflict
        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna',
            ], 409);
        }

        $status = $request->status_tonton ?? 'watchlist';

        $user->media()->attach($request->media_id, ['status_tonton' => $status]);

        return response()->json([
            'message' => 'Media berhasil di-attach ke koleksi pengguna!',
        ], 201);
    }

    // 7. Custom Action: Detach relasi Many-to-Many
    public function hapusKoleksi($userId, $mediaId)
    {
        $user = User::find($userId);
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        $user->media()->detach($mediaId);

        return response()->json([
            'message' => 'Media berhasil di-detach dari koleksi pengguna!',
        ]);
    }

    // 8. Lihat Koleksi User (Eager Loading)
    public function lihatKoleksi($userId)
    {
        $user = User::with('media')->find($userId);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        return response()->json([
            'user' => [
                'id'    => $user->id,
                'nama'  => $user->name,
                'email' => $user->email,
            ],
            'koleksi_media' => $user->media->map(function ($item) {
                return [
                    'id'            => $item->id,
                    'judul'         => $item->judul,
                    'tipe'          => $item->tipe,
                    'genre'         => $item->genre,
                    'rating'        => (float) $item->rating,
                    'poster_url'    => $item->poster ? asset(Storage::url($item->poster)) : null,
                    'status_tonton' => $item->pivot->status_tonton,
                ];
            }),
        ]);
    }
}
