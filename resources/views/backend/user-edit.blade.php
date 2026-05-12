@extends('layouts.app')

@section('title','Edit User')

@section('content')

<h3>Edit User</h3>

<form>
    <input type="text" value="{{ $user->name }}" class="form-control mb-2">
    <input type="email" value="{{ $user->email }}" class="form-control mb-2">
</form>

@endsection