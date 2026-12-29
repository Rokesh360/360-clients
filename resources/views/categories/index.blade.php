@extends('layouts.admin')
@section('title','Categories')
@section('content')
<div class="card">
    <div class="card-header page-card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 page-title">Categories</h5>
        <div class="page-card-actions d-flex gap-2">
            <a href="{{ route('categories.template') }}" class="btn btn-outline-secondary">Download Template</a>
            <form method="POST" action="{{ route('categories.import') }}" enctype="multipart/form-data" class="import-form d-flex gap-2">
                @csrf
                <input type="file" name="file" accept=".csv,.txt,text/csv" class="form-control form-control-sm" required>
                <button type="submit" class="btn btn-sm btn-primary text-nowrap">Bulk Import</button>
            </form>
            <a href="{{ route('categories.create') }}" class="btn btn-warning">+ Add Category</a>
        </div>
    </div>
    <div class="card-body">
        @error('file')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
        <div class="data-table-wrapper">
            <table id="categoriesTable" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="sno-col">S.No.</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)<tr>
                        <td class="sno-col">{{ $loop->iteration }}</td>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td><span class="badge {{ $category->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($category->status) }}</span></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('categories.edit',$category) }}" title="Edit" aria-label="Edit {{ $category->name }}">✎</a>
                            <form class="d-inline delete-record-form" data-record-name="{{ $category->name }}" method="POST" action="{{ route('categories.destroy',$category) }}">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete {{ $category->name }}">🗑</button></form>
                        </td>
                    </tr>@endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(function() {
        const table = new DataTable('#categoriesTable', {
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: {
                emptyTable: 'No categories found.'
            },
            order: [],
            columnDefs: [{
                orderable: false,
                targets: [0, 3]
            }]
        });
        $('#categoriesTable').on('draw.dt', function() {
            table.column(0, { page: 'current' }).nodes().each(function(cell, index) {
                cell.textContent = index + 1;
            });
        }).trigger('draw.dt');
    });
</script>
@endpush