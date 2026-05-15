@extends('layouts.app')

@section('content')
<div class="page-header"><h1>Add User</h1></div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">@csrf
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Role *</label><select name="role" class="form-select"><option value="parent">Parent</option><option value="admin">Admin</option></select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Gender</label><select name="gender" class="form-select"><option value="">Select</option><option value="male">Male</option><option value="female">Female</option></select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
                <div class="col-md-12 mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control"></textarea></div>
            </div>
            <button class="btn btn-primary">Create</button>
        </form>
    </div>
</div>
@endsection