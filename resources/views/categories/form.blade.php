@extends('layouts.admin')
@section('title',$category->exists?'Edit Category':'Add Category')
@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0 page-title">{{ $category->exists?'Edit Category':'Add Category' }}</h5>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ $category->exists?route('categories.update',$category):route('categories.store') }}">@csrf @if($category->exists)@method('PUT')@endif
            <div class="row g-3 align-items-start">
                <div class="col-lg-3"><label class="form-label" for="category-name">Name *</label><input id="category-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name',$category->name) }}" required maxlength="255">@error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                <div class="col-lg-3"><label class="form-label" for="category-status">Status *</label><select id="category-status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="">Select status</option>
                        <option value="active" @selected(old('status',$category->status ?: 'active')==='active')>Active</option>
                        <option value="inactive" @selected(old('status',$category->status)==='inactive')>Inactive</option>
                    </select>@error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                <div class="col-lg-2 d-flex gap-2 pt-lg-4"><button class="btn btn-primary">{{ $category->exists?'Update':'Create' }}</button><a href="{{ route('categories.index') }}" class="btn btn-light">Cancel</a></div>
            </div>
        </form>
    </div>
</div>
@endsection