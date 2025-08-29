<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GalleryImage;
use App\Services\FileUploadService;

class GalleryController extends Controller
{
    protected $fileService;

    public function __construct(FileUploadService $fileService)
    {
        $this->fileService = $fileService;
    }

    // Show all images
    public function index()
    {
        $images = GalleryImage::latest()->get();
        return view('admin.gallery.index', compact('images'));
    }

    // Store multiple images
    public function store(Request $request)
    {
        $request->validate([
            'images'   => 'required|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        foreach ($request->file('images') as $file) {
            $gallery = GalleryImage::create(['image' => null]);
            $this->fileService->uploadFile($file, $gallery, 'image', 'galleries');
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Images uploaded successfully!');
    }

    // Delete
    public function destroy(GalleryImage $gallery)
    {
        $this->fileService->deleteFile($gallery, 'image');
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Image deleted successfully!');
    }
}