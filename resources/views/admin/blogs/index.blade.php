@extends('admin.layouts.app')

@section('pagetitle', config('custom.blogs_title'))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0 d-flex justify-content-between align-items-center">
                    <div class="main-title">
                        <h3 class="m-0">Blogs List</h3>
                    </div>
                    <div class="box_right d-flex lms_block">
                        <div class="add_button ms-2">
                            <a href="{{ route('admin.blogs.create') }}" class="btn_1">Add Blog</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="white_card_body">
                <div class="QA_section">
                    <div class="QA_table mb_30">
                        <table class="table lms_table_active">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Main Image</th>
                                    <th>Created At</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blogs as $index => $blog)
                                    <tr>
                                        <td>{{ $blogs->firstItem() + $index }}</td>
                                        <td>{{ $blog->title }}</td>
                                        <td>
                                            @if($blog->main_image)
                                                <img src="{{ asset('storage/'.$blog->main_image) }}" width="60" class="rounded">
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>{{ $blog->created_at->format('d M Y') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="action_btn mr_10">
                                                <i class="far fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Delete this blog?')" class="action_btn text-danger bg-transparent border-0 p-0" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No blogs found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-3">
                        {{ $blogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection