@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
<div class="page-heading"><div><div class="eyebrow">ACCESS CONTROL / EDIT USER</div><h1>Edit {{ $user->name }}</h1><p>Perbarui profil, password, dan role pengguna.</p></div></div>
@include('users._form')
@endsection
