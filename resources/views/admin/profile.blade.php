@extends('admin.layouts.app')
@section('pagetitle', 'Admin Profile')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">Profile</h3>
                    </div>
                </div>
            </div>

            <div class="white_card_body">
                <div class="row">
                    {{-- Sidebar Info --}}
                    <div class="col-lg-4 col-xl-3 mb_30">
                        <div class="card shadow-sm mb_20">
                            <div class="card-header bg-primary text-white">
                                Welcome, {{ auth()->user()->name }}
                            </div>
                            <div class="card-body text-center">
                                <h5>{{ auth()->user()->name }}</h5>
                                <p class="text-muted">{{ auth()->user()->role_name ?? 'Administrator' }}</p>
                            </div>
                        </div>

                        {{-- <div class="card shadow-sm mb_20">
                            <div class="card-header bg-primary text-white">About Me</div>
                            <div class="card-body">
                                <p class="mb-2"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            </div>
                        </div> --}}
                    </div>

                    {{-- Main Content --}}
                    <div class="col-lg-8 col-xl-9">
                        <div class="white_card p-3">
                            {{-- Nav Tabs --}}
                            <ul class="nav nav-tabs mb-4" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#overview">Overview</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#editProfile">Edit Profile</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#password">Change Password</a>
                                </li>
                            </ul>

                            {{-- Tab Content --}}
                            <div class="tab-content">
                                {{-- Overview --}}
                                <div class="tab-pane fade show active" id="overview">
                                    <h5 class="mb_20">About</h5>
                                    <p>{{ auth()->user()->about ?? 'No bio available.' }}</p>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-6 mb_15"><strong>Full Name:</strong> {{ auth()->user()->name }}</div>
                                        <div class="col-md-6 mb_15"><strong>Email:</strong> {{ auth()->user()->email }}</div>
                                        {{-- <div class="col-md-6 mb_15"><strong>Phone:</strong> {{ auth()->user()->phone ?? 'N/A' }}</div>
                                        <div class="col-md-6 mb_15"><strong>Company:</strong> {{ auth()->user()->company ?? 'N/A' }}</div> --}}
                                    </div>
                                </div>

                                {{-- Edit Profile --}}
                                <div class="tab-pane fade" id="editProfile">
                                    <form id="profileForm" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">
                                            <div class="col-lg-6 mb_15">
                                                <div class="common_input">
                                                    <input type="text" name="name" placeholder="Full Name" value="{{ old('name', auth()->user()->name) }}" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 mb_15">
                                                <div class="common_input">
                                                    <input type="email" name="email" placeholder="Email" value="{{ old('email', auth()->user()->email) }}" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 mb_15">
                                                <div class="common_input">
                                                    <textarea class="form-control" name="about" placeholder="Write something about yourself...">{{ old('about', auth()->user()->about) }}</textarea>
                                                </div>
                                            </div>
                                            {{-- <div class="col-lg-12 mb_15">
                                                <label class="form-label">Profile Picture</label>
                                                <input type="file" name="profile_picture" class="form-control">
                                                @if(auth()->user()->profile_pic_url)
                                                    <div class="mt-2">
                                                        <img src="{{ asset('storage/'.auth()->user()->profile_pic_url) }}" width="100" class="rounded">
                                                    </div>
                                                @endif
                                            </div> --}}
                                            <div class="col-12">
                                                <button type="submit" class="btn_1 radius_btn d-block w-100">Save Changes</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                {{-- Change Password --}}
                                <div class="tab-pane fade" id="password">
                                    <form id="passwordForm" action="{{ route('admin.profile.password') }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">
                                            <div class="col-12 mb_15">
                                                <div class="common_input">
                                                    <input type="password" id="new_password" name="new_password" placeholder="New Password" required minlength="6">
                                                </div>
                                            </div>
                                            <div class="col-12 mb_15">
                                                <div class="common_input">
                                                    <input type="password" name="new_password_confirmation" placeholder="Confirm New Password" required equalTo="#new_password">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn_1 radius_btn d-block w-100">Update Password</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div> {{-- tab-content --}}
                        </div>
                    </div>
                </div> {{-- row --}}
            </div>
        </div>
    </div>
</div>
@endsection

{{-- ✅ Client-side validation --}}
@push('scripts')
<script>
$(function () {
    // Profile form validation
    $("#profileForm").validate({
        rules: {
            name: "required",
            email: { required: true, email: true },
        }
    });

    // Password form validation
    $("#passwordForm").validate({
        rules: {
            new_password: {
                required: true,
                minlength: 6
            },
            new_password_confirmation: {
                required: true,
                minlength: 6,
                equalTo: "#new_password"
            }
        }
    });
});
</script>
@endpush