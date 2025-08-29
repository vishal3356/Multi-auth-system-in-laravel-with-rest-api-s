<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\FileUploadService;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.form');
    }

    public function store(Request $request, FileUploadService $fileUploadService)
    {
        $request->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:10',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $blog = Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
        ]);

        if ($request->hasFile('main_image')) {
            $fileUploadService->uploadFile(
                file: $request->file('main_image'),
                model: $blog,
                column: 'main_image',
                folder: 'blogs'
            );
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog, FileUploadService $fileUploadService)
    {
        $request->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:10',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $blog->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
        ]);

        if ($request->hasFile('main_image')) {
            $fileUploadService->uploadFile(
                file: $request->file('main_image'),
                model: $blog,
                column: 'main_image',
                folder: 'blogs'
            );
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully');
    }

    public function destroy(Blog $blog, FileUploadService $fileUploadService)
    {
        if ($blog->main_image) {
            $fileUploadService->deleteFile($blog, 'main_image');
        }
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully');
    }
}