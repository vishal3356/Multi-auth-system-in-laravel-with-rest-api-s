@extends('admin.layouts.app')
@section('pagetitle', config('custom.gallery_title'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-12">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                    </div>
                </div>
            </div>

            <div class="white_card_body">
                {{-- Upload Form --}}
                <form id="galleryForm" action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="mb_30">
                    @csrf
                    <div class="common_input mb_15">
                        <label class="form-label d-block">Upload Images (Max 10)</label>
                        <input type="file" name="images[]" class="form-control" multiple required>
                        @error('images') <small class="text-danger">{{ $message }}</small> @enderror
                        @error('images.*') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="create_report_btn mt_20">
                        <button type="submit" class="btn_1 radius_btn d-block w-100">Upload</button>
                    </div>
                </form>

                {{-- Gallery Grid --}}
                <div class="row justify-content-center">
                    @forelse($images as $index => $img)
                        <div class="col-lg-4 col-md-6 mb_30">
                            <div class="single_wow_amin wow fadeInUp" 
                                 data-wow-duration="1s" 
                                 data-wow-delay=".{{ ($index % 3)+1 }}s">
                                 <img class="img-fluid img-thumbnail" 
                                      src="{{ asset('storage/'.$img->image) }}" 
                                      data-tilt-perspective="300" 
                                      data-tilt-speed="400" 
                                      data-tilt-max="5" 
                                      style="height:250px; object-fit:cover;" 
                                      alt="Gallery Image">

                                 {{-- Delete Button --}}
                                 <div class="text-center mt-2">
                                     <form action="{{ route('admin.gallery.destroy', $img->id) }}" 
                                           method="POST" 
                                           onsubmit="return confirm('Delete this image?');">
                                         @csrf @method('DELETE')
                                         <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                     </form>
                                 </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center">No images uploaded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Form validation
        $("#galleryForm").validate({
            rules: {
                "images[]": {
                    required: true,
                    extension: "jpg|jpeg|png"
                }
            },
            messages: {
                "images[]": {
                    required: "Please select at least one image",
                    extension: "Only jpg, jpeg, png formats allowed"
                }
            },
            errorElement: "small",
            errorClass: "text-danger"
        });

        // Limit max 10 files
        $('input[name="images[]"]').on('change', function () {
            if (this.files.length > 10) {
                alert("You can upload a maximum of 10 images at once.");
                $(this).val('');
            }
        });
    });
</script>
@endpush