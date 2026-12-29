@extends('layouts.admin')
@section('title',$industry->exists?'Edit Industry':'Add Industry')
@section('content')
<div class="card"><div class="card-header"><h5 class="mb-0 page-title">{{ $industry->exists?'Edit Industry':'Add Industry' }}</h5></div><div class="card-body p-4">
<form method="POST" action="{{ $industry->exists?route('industries.update',$industry):route('industries.store') }}">@csrf @if($industry->exists)@method('PUT')@endif
<div class="row g-3 align-items-start">
<div class="col-lg-5"><label class="form-label" for="industry-name">Name *</label><input id="industry-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name',$industry->name) }}" required maxlength="255">@error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
<div class="col-lg-4"><label class="form-label" for="industry-status">Status *</label><select id="industry-status" name="status" class="form-select @error('status') is-invalid @enderror" required><option value="">Select status</option><option value="active" @selected(old('status',$industry->status ?: 'active')==='active')>Active</option><option value="inactive" @selected(old('status',$industry->status)==='inactive')>Inactive</option></select>@error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
<div class="col-lg-3 d-flex gap-2 pt-lg-4"><button class="btn btn-primary">{{ $industry->exists?'Update':'Create' }}</button><a href="{{ route('industries.index') }}" class="btn btn-light">Cancel</a></div>
</div>
</form></div></div>
@endsection
