<?php

// app/Http/Controllers/Admin/MediaController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index() {
        // En yeniler en üstte olacak şekilde grid için verileri çekiyoruz
        $medias = Media::latest()->get();
        return view('admin.media.index', compact('medias'));
    }

    public function upload(Request $request) {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // WordPress stili Yıl/Ay klasörlemesi (örn: uploads/2026/09/)
            $folder = 'uploads/' . date('Y/m'); 
            $path = $file->store($folder, 'public');
            
            $media = Media::create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            ]);

            return response()->json(['status' => 'success', 'media' => $media, 'url' => $media->url]);
        }
        return response()->json(['status' => 'error'], 400);
    }

    // Modal içerisine detayları getiren AJAX endpoint'i
    public function getDetails(Media $media) {
        $media->formatted_size = number_format($media->size / 1024, 2) . ' KB';
        $media->formatted_date = $media->created_at->format('d F Y');
        $media->full_url = $media->url;
        return response()->json($media);
    }

    // Alt metin, başlık vb. bilgileri güncelleme
    public function update(Request $request, Media $media) {
        $media->update($request->only(['title', 'alt_text', 'caption', 'description']));
        return response()->json(['status' => 'success']);
    }

    public function destroy(Media $media) {
        Storage::disk('public')->delete($media->file_path);
        $media->delete();
        return response()->json(['status' => 'success']);
    }
}