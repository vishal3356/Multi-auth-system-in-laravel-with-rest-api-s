@extends('admin.layouts.app')

@section('pagetitle', isset($user) ? config('custom.edituser_title') : config('custom.adduser_title'))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">{{ isset($user) ? 'Edit User' : 'Add New User' }}</h3>
                    </div>
                </div>
            </div>

            <div class="white_card_body">
                <form id="userForm" 
                      action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" 
                      method="POST" 
                      enctype="multipart/form-data" novalidate>
                    @csrf
                    @if(isset($user))
                        @method('PUT')
                    @endif

                    <div class="row">
                        {{-- Name --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <input type="text" id="name" name="name" placeholder="Full Name" 
                                       value="{{ old('name', $user->name ?? '') }}" required>
                                <small class="text-danger error" id="nameError"></small>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <input type="email" id="email" name="email" placeholder="Email Address" 
                                       value="{{ old('email', $user->email ?? '') }}" required>
                                <small class="text-danger error" id="emailError"></small>
                            </div>
                        </div>

                        {{-- Role --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <select id="role" name="role" 
                                        class="nice_Select2 nice_Select_line wide" required>
                                    <option value="" disabled {{ !isset($user) ? 'selected' : '' }}>Select Role</option>
                                    <option value="1" {{ old('role', $user->role ?? '') == 1 ? 'selected' : '' }}>User</option>
                                    <option value="2" {{ old('role', $user->role ?? '') == 2 ? 'selected' : '' }}>Vendor</option>
                                </select>
                                <small class="text-danger error" id="roleError"></small>
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <input type="password" id="password" name="password" placeholder="Password">
                                @if(isset($user))
                                    <small class="text-muted">(Leave blank to keep current)</small>
                                @endif
                                <small class="text-danger error" id="passwordError"></small>
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password">
                                <small class="text-danger error" id="confirmPasswordError"></small>
                            </div>
                        </div>

                        {{-- Profile Picture --}}
                        <div class="col-lg-6">
                            <div class="common_input mb_15">
                                <input type="file" id="profile_picture" name="profile_picture" class="form-control">
                                <small class="text-muted">Allowed: jpg, jpeg, png | Max: 2MB</small>
                                <small class="text-danger error" id="profilePictureError"></small>

                                @if(isset($user) && $user->profile_pic_url)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'.$user->profile_pic_url) }}" 
                                            alt="Profile Picture" width="100" class="rounded">
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="col-12">
                            <div class="create_report_btn mt_30">
                                <button type="submit" class="btn_1 radius_btn d-block w-100 text-center">
                                    {{ isset($user) ? 'Update User' : 'Add User' }}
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
{{-- Keep the same validation script --}}
@push('scripts')
<script>
$(document).ready(function () {
    $("#userForm").validate({
        rules: {
            name: { required: true, minlength: 3, lettersonly: true },
            email: {
                required: true,
                email: true,
                remote: {
                    url: "{{ route('admin.check.email') }}",
                    type: "post",
                    data: {
                        _token: function() { return "{{ csrf_token() }}"; },
                        email: function() { return $("#email").val(); },
                        id: function() { return "{{ isset($user) ? $user->id : '' }}"; }
                    }
                }
            },
            role: { required: true },
            password: {
                @if(!isset($user)) required: true, @endif
                minlength: 8,
                pwcheck: true
            },
            password_confirmation: { equalTo: "#password" },
            profile_picture: { extension: "jpg|jpeg|png", filesize: 2097152 }
        },
        messages: {
            name: { required: "Name is required", minlength: "At least 3 characters", lettersonly: "Only letters allowed" },
            email: { required: "Email is required", email: "Enter valid email", remote: "This email is already taken" },
            role: { required: "Please select a role" },
            password: { required: "Password is required", minlength: "At least 8 chars", pwcheck: "Must include upper, lower, number, special char" },
            password_confirmation: { equalTo: "Passwords must match" },
            profile_picture: { extension: "Only jpg, jpeg, png", filesize: "File must be < 2MB" }
        }
    });

    $.validator.addMethod("lettersonly", function(value, element) {
        return this.optional(element) || /^[A-Za-z\s]+$/.test(value);
    });

    $.validator.addMethod("pwcheck", function(value, element) {
        return this.optional(element) || /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])/.test(value);
    });

    $.validator.addMethod("filesize", function(value, element, param) {
        return this.optional(element) || (element.files[0].size <= param)
    });
});
</script>
@endpush