@extends('admin.layouts.app')

@section('pagetitle', isset($vendorCategory) ? 'Edit Vendor Category' : 'Add Vendor Category')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">{{ isset($vendorCategory) ? 'Edit Category' : 'Add New Category' }}</h3>
                    </div>
                </div>
            </div>

            <div class="white_card_body">
                <form id="categoryForm"
                    action="{{ isset($vendorCategory) 
                                ? route('admin.categories.update', $vendorCategory) 
                                : route('admin.categories.store') }}"
                    method="POST" novalidate>
                    @csrf
                    @if(isset($vendorCategory))
                        @method('PUT')
                    @endif

                    <div class="row">
                        {{-- Category Name --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <input type="text" id="name" name="name" placeholder="Category Name"
                                       value="{{ old('name', $vendorCategory->name ?? '') }}" required>
                                <small class="text-danger error" id="nameError"></small>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="col-lg-12">
                            <div class="common_input mb_15">
                                <input 
                                    type="text" 
                                    id="description" 
                                    class="form-control" 
                                    name="description" 
                                    placeholder="Description" 
                                    value="{{ old('description', $vendorCategory->description ?? '') }}"
                                >
                                <small class="text-danger error" id="descriptionError"></small>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="col-12">
                            <div class="create_report_btn mt_30">
                                <button type="submit" class="btn_1 radius_btn d-block w-100 text-center">
                                    {{ isset($vendorCategory) ? 'Update Category' : 'Add Category' }}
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
<script>
$(document).ready(function () {
    $("#categoryForm").validate({
        rules: {
            name: { 
                required: true, 
                minlength: 3,
                remote: {
                    url: "{{ route('admin.categories.checkDuplicate') }}",
                    type: "post",
                    data: {
                        name: function () {
                            return $("#name").val();
                        },
                        id: "{{ $vendorCategory->id ?? '' }}", // pass id if editing
                        _token: "{{ csrf_token() }}"
                    }
                }
            },
            description: { required: true, maxlength: 500 }
        },
        messages: {
            name: { 
                required: "Category name is required", 
                minlength: "At least 3 characters",
                remote: "This category already exists"
            },
            description: { maxlength: "Max 500 characters allowed" }
        }
    });
});
</script>
@endpush