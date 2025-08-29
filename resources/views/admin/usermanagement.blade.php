@extends('admin.layouts.app')
@section('pagetitle', config('custom.userpage_title'))
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="white_card card_height_100 mb_30 pt-4">
            <div class="white_card_body">
                <div class="QA_section">
                    <div class="white_box_tittle list_header">
                        <h4>User List</h4>
                        <div class="box_right d-flex lms_block">
                            <div class="add_button ms-2">
                                <a href="{{ route('admin.add.user') }}" class="btn_1">Add User</a>
                            </div>
                        </div>
                    </div>

                    <div class="QA_table mb_30">
                        <table class="table lms_table_active">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">User</th>
                                    <th scope="col">Email Address</th>
                                    <th scope="col">Date Created</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $user)
                                    <tr>
                                        <th scope="row">{{ $users->firstItem() + $index }}</th>
                                        <td>
                                            <a href="#">
                                                <img src="{{ $user->profile_pic_url ? asset('storage/' . $user->profile_pic_url) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }}" 
                                                     class="rounded-circle me-2" width="32" height="32" alt="Avatar">
                                                {{ $user->name }}
                                            </a>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</td>
                                        <td>
                                            @if($user->role == 1)
                                                <span class="badge bg-primary">User</span>
                                            @elseif($user->role == 2)
                                                <span class="badge bg-warning text-dark">Vendor</span>
                                            @else
                                                <span class="badge bg-secondary">Unknown</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->status ?? true)
                                                <a href="#" class="status_btn">Active</a>
                                            @else
                                                <a href="#" class="status_btn bg-danger">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="action_btns d-flex">
                                                <a href="{{ route('admin.users.edit', $user->id) }}" class="action_btn mr_10" title="Edit">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action_btn text-danger bg-transparent border-0 p-0"
                                                            onclick="return confirm('Are you sure you want to delete this user?')" 
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No users found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection