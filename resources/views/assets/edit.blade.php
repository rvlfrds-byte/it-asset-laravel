@extends('layouts.app')
@section('title', 'Edit Aset')
@section('content')
<div class="page-heading"><div><div class="eyebrow">ASSET INVENTORY / EDIT</div><h1>Edit {{ $asset->asset_code }}</h1><p>Perbarui informasi aset dan masa berlakunya.</p></div></div>
@include('assets._form')
@endsection
