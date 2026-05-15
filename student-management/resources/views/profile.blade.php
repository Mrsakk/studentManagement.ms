@extends('layouts.app')

@section('content')
<div class="page-header"><h1>My Profile</h1></div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="user-avatar mx-auto mb-3" style="width: 120px; height: 120px; font-size: 3rem;">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                    @else
                        {{ substr($user->name, 0, 1) }}
                    @endif
                </div>
                <h4>{{ $user->name }}</h4>
                <p class="text-muted text-capitalize">{{ $user->role }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Edit Profile</div>
            <div class="card-body">
                <form action="{{ route('my-profile.update') }}" method="POST" enctype="multipart/form-data">@csrf
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $user->email }}" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ $user->phone }}"></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Gender</label><select name="gender" class="form-select"><option value="">Select</option><option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option><option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option></select></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="{{ $user->date_of_birth }}"></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
                        <div class="col-md-12 mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control">{{ $user->address }}</textarea></div>
                    </div>
                    <button class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection