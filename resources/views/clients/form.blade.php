@extends('layouts.admin')
@section('title',$client->exists?'Edit Client':'Add Client')
@section('content')
<div class="card"><div class="card-header"><h5 class="mb-0 page-title">{{ $client->exists?'Edit Client':'Add Client' }}</h5></div><div class="card-body p-4">
<form method="POST" action="{{ $client->exists?route('clients.update',$client):route('clients.store') }}">@csrf @if($client->exists)@method('PUT')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control" value="{{ old('name',$client->name) }}" required maxlength="255"></div>
<div class="col-md-6"><label class="form-label">Company</label><input name="company" class="form-control" value="{{ old('company',$client->company) }}" maxlength="255"></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$client->email) }}" maxlength="255"></div>
<div class="col-md-6"><label class="form-label">Phone</label><input name="phone" type="tel" inputmode="numeric" class="form-control" value="{{ old('phone',$client->phone) }}" minlength="10" maxlength="50" pattern="[0-9]{10,50}" title="Enter at least 10 digits only" oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div>
<div class="col-md-6"><label class="form-label">Industry *</label><select id="industryId" name="industry_id" class="form-select" required><option value="">Select industry</option>@foreach($industries as $industry)<option value="{{ $industry->id }}" @selected(old('industry_id',$client->industry_id)==$industry->id)>{{ $industry->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Category *</label><select id="categoryId" name="category_id" class="form-select" required><option value="">Select category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$client->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2">{{ old('address',$client->address) }}</textarea></div>
<div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3">{{ old('notes',$client->notes) }}</textarea></div>
</div>
<div class="mt-4"><button class="btn btn-primary">{{ $client->exists?'Update':'Create' }}</button> <a href="{{ route('clients.index') }}" class="btn btn-light">Cancel</a></div>
</form></div></div>
@endsection
@push('scripts')
@endpush
