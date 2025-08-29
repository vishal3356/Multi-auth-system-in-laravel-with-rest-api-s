@extends('admin.layouts.app')

@section('pagetitle', isset($blog) ? config('custom.editblog_title') : config('custom.addblog_title'))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">{{ isset($blog) ? 'Edit Blog' : 'Add New Blog' }}</h3>
                    </div>
                </div>
            </div>

            <div class="white_card_body">
                <form id="blogForm" 
                      action="{{ isset($blog) ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store') }}" 
                      method="POST" 
                      enctype="multipart/form-data" novalidate>
                    @csrf
                    @if(isset($blog)) @method('PUT') @endif

                    <div class="row">
                        {{-- Title --}}
                        <div class="col-lg-12">
                            <div class="common_input mb_15">
                                <input type="text" name="title" placeholder="Blog Title"
                                       value="{{ old('title', $blog->title ?? '') }}" required>
                                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="col-lg-12">
                            <div class="common_input mb_15">
                                <textarea name="content" id="editor" rows="6" placeholder="Write your content here...">{{ old('content', $blog->content ?? '') }}</textarea>
                                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Main Image --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <input type="file" name="main_image" class="form-control">
                                <small class="text-muted">Allowed: jpg, jpeg, png</small>
                                @error('main_image') <small class="text-danger">{{ $message }}</small> @enderror

                                @if(isset($blog) && $blog->main_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'.$blog->main_image) }}" 
                                             alt="Main Image" width="120" class="rounded">
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="col-12">
                            <div class="create_report_btn mt_30 d-flex gap-2">
                                <button type="submit" class="btn_1 radius_btn d-block w-100">
                                    {{ isset($blog) ? 'Update Blog' : 'Add Blog' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- TinyMCE --}}
<script src="https://cdn.tiny.cloud/1/6qgfnc25phh2mlt5pro4u9wb4nxkx5o099r9y3a4qgbwz9e7/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
<script>
    tinymce.init({
        selector: '#editor',
        plugins: [
            'anchor autolink charmap codesample emoticons link lists media searchreplace table visualblocks wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code',
        height: 300
    });
</script>

{{-- jQuery Validation --}}
<script>
    $(document).ready(function () {
        $("#blogForm").validate({
            rules: {
                title: { required: true, minlength: 3 },
                content: { required: true, minlength: 10 },
                main_image: { @if(!isset($blog)) required: true, @endif extension: "jpg|jpeg|png" }
            },
            messages: {
                title: { required: "Title is required", minlength: "At least 3 characters" },
                content: { required: "Content is required", minlength: "At least 10 characters" },
                main_image: { required: "Image is required", extension: "Only jpg, jpeg, png allowed" }
            },
            errorElement: "small",
            errorClass: "text-danger"
        });
    });
</script>
@endpush