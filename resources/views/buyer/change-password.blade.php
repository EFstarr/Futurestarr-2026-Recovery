@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1>Change Password</h1>
    <form method="POST" action="#">
        @csrf
        <div class="form-group">
            <input type="password" name="current_password" class="form-control" placeholder="Current Password">
        </div>
        <div class="form-group">
            <input type="password" name="new_password" class="form-control" placeholder="New Password">
        </div>
        <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
</div>
@endsection
