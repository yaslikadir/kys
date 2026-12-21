<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MediaController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Media::query();

        // 1. Dosya İsmine Göre Arama (Sağdaki Arama Kutusu)
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 2. Dosya Tipine Göre Filtreleme (Soldaki Açılır Menü)
        if ($request->filled('type')) {
            $type = $request->type;
            if ($type == 'image') {
                $query->where('mime_type', 'like', 'image/%');
            } elseif ($type == 'video') {
                $query->where('mime_type', 'like', 'video/%');
            } elseif ($type == 'document') {
                $query->where(function($q) {
                    $q->where('mime_type', 'like', 'application/%')
                      ->orWhere('mime_type', 'like', 'text/%');
                });
            }
        }

        // Çok dosya olduğunda sayfa çökmesin diye WordPress gibi sayfalama (Pagination) ekliyoruz (Örn: Her sayfada 48 öğe)
        $mediaFiles = $query->orderBy('id', 'desc')->paginate(48)->withQueryString();

        return view('backend.media.index', compact('mediaFiles'));
    }

    public function store(Request $request)
    {
        // Güvenlik: İzin verilen tüm formatları (Görsel, Belge, Video, Arşiv) ve max 50MB sınırını belirliyoruz
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,svg,pdf,mp4,avi,mov,doc,docx,xls,xlsx,zip,rar|max:51200'
        ]);

        $file = $request->file('file');
        
        // Orijinal dosya adını temizleyip benzersiz bir isim oluştur (Boşlukları ve Türkçe karakterleri siler)
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $fileName = time() . '-' . Str::slug($originalName) . '.' . $extension;

        // Dosyayı sunucuya yükle
        $file->move(public_path('uploads/media'), $fileName);
        $filePath = 'uploads/media/' . $fileName;

        // Dosya boyutunu insan okuyabilir formata (KB / MB) çevir
        $bytes = filesize(public_path($filePath));
        $size = $bytes >= 1048576 
                ? number_format($bytes / 1048576, 2) . ' MB' 
                : number_format($bytes / 1024, 2) . ' KB';

        // Veritabanına kaydet
        $media = Media::create([
            'name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'mime_type' => $file->getClientMimeType(),
            'size' => $size,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dosya başarıyla yüklendi.',
            'media' => $media
        ]);
    }

    public function destroy(Media $medium)
    {
        // Sunucudan fiziki dosyayı sil
        if (File::exists(public_path($medium->file_path))) {
            File::delete(public_path($medium->file_path));
        }
        
        // Veritabanından sil
        $medium->delete();

        return redirect()->back()->with('success', 'Dosya kalıcı olarak silindi.');
    }

    // Sayfa oluşturucu içinden AJAX ile görselleri çekmek için
    public function apiList()
    {
        // Sadece resimleri (image) getir
        $mediaFiles = Media::where('mime_type', 'like', 'image/%')->orderBy('id', 'desc')->paginate(36);
        
        // JSON'a tam URL yolunu ekleyerek döndür
        $mediaFiles->getCollection()->transform(function ($item) {
            $item->full_url = asset($item->file_path);
            return $item;
        });

        return response()->json($mediaFiles);
    }
}