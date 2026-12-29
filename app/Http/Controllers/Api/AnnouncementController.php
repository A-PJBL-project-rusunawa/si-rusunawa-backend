<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
class AnnouncementController extends Controller
{
    /**
     * Query dasar pengumuman beserta informasi pembuatnya.
     */
    private function announcementQuery()
    {
        return Announcement::with('user:id,name');
    }
    /**
     * Menampilkan pengumuman yang sudah diterbitkan.
     */
    public function index()
    {
        $announcements = $this->announcementQuery()
            ->where('is_published', true)
            ->latest('published_at')
            ->get();
        return response()->json([
            'message' => 'Daftar pengumuman berhasil diambil.',
            'data' => $announcements,
        ]);
    }
    /**
     * Menampilkan detail pengumuman yang sudah diterbitkan.
     */
    public function show($id)
    {
        $announcement = $this->announcementQuery()
            ->where('is_published', true)
            ->findOrFail($id);
        return response()->json([
            'message' => 'Detail pengumuman berhasil diambil.',
            'data' => $announcement,
        ]);
    }
    /**
     * Menampilkan seluruh pengumuman untuk admin.
     */
    public function adminIndex()
    {
        $announcements = $this->announcementQuery()
            ->latest()
            ->get();
        return response()->json([
            'message' => 'Seluruh pengumuman berhasil diambil.',
            'data' => $announcements,
        ]);
    }
    /**
     * Menampilkan detail pengumuman untuk admin.
     */
    public function adminShow($id)
    {
        $announcement = $this->announcementQuery()
            ->findOrFail($id);
        return response()->json([
            'message' => 'Detail pengumuman berhasil diambil.',
            'data' => $announcement,
        ]);
    }
    /**
     * Membuat pengumuman baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
        ]);
        $announcement = Announcement::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category' => $validated['category'],
            'is_published' => false,
            'published_at' => null,
        ]);
        return response()->json([
            'message' => 'Pengumuman berhasil dibuat.',
            'data' => $announcement,
        ], 201);
    }
    /**
     * Memperbarui pengumuman.
     */
    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'category' => 'sometimes|required|string|max:100',
        ]);
        $announcement->update($validated);
        return response()->json([
            'message' => 'Pengumuman berhasil diperbarui.',
            'data' => $announcement->fresh(),
        ]);
    }
    /**
     * Menerbitkan pengumuman.
     */
    public function publish($id)
    {
        $announcement = Announcement::findOrFail($id);
        if (!$announcement->is_published) {
            $announcement->update([
                'is_published' => true,
                'published_at' => now(),
            ]);
        }
        return response()->json([
            'message' => 'Pengumuman berhasil diterbitkan.',
            'data' => $announcement->fresh(),
        ]);
    }
    /**
     * Menghapus pengumuman.
     */
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();
        return response()->json([
            'message' => 'Pengumuman berhasil dihapus.',
        ]);
    }
}
