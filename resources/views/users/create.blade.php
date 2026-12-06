@extends('layouts.app')
@section('title', 'Tambah User')
@section('content')
<div class="page-heading"><div><div class="eyebrow">ACCESS CONTROL / NEW USER</div><h1>Tambah Pengguna</h1><p>Buat akun baru dan tentukan role.</p></div></div>
@include('users._form')
@endsection
