@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Edit User</h1></div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="{{ $user->email }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Role</label><select name="role" class="form-select" disabled><option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option><option value="parent" {{ $user->role == 'parent' ? 'selected' : '' }}>Parent</option></select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ $user->phone }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Gender</label><select name="gender" class="form-select"><option value="">Select</option><option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option><option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option></select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
                <div class="col-md-12 mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control">{{ $user->address }}</textarea></div>
            </div>
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection