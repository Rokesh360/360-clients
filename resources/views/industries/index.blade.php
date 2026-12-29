@extends('layouts.admin')
@section('title','Industries')
@section('content')
<div class="card">
    <div class="card-header page-card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 page-title">Industries</h5>
        <div class="page-card-actions d-flex gap-2">
            <a href="{{ route('industries.template') }}" class="btn btn-outline-secondary">Download Template</a>
            <form method="POST" action="{{ route('industries.import') }}" enctype="multipart/form-data" class="import-form d-flex gap-2">
                @csrf
                <input type="file" name="file" accept=".csv,.txt,text/csv" class="form-control form-control-sm" required>
                <button type="submit" class="btn btn-sm btn-primary text-nowrap">Bulk Import</button>
            </form>
            <a href="{{ route('industries.create') }}" class="btn btn-warning">+ Add Industry</a>
        </div>
    </div>
    <div class="card-body">
        @error('file')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
        <div class="data-table-wrapper">
            <table id="industriesTable" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="sno-col">S.No.</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($industries as $industry)<tr>
                        <td class="sno-col">{{ $loop->iteration }}</td>
                        <td><strong>{{ $industry->name }}</strong></td>
                        <td><span class="badge {{ $industry->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($industry->status) }}</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('industries.edit',$industry) }}" title="Edit" aria-label="Edit {{ $industry->name }}">✎</a>
                            <form class="d-inline delete-record-form" data-record-name="{{ $industry->name }}" method="POST" action="{{ route('industries.destroy',$industry) }}">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete {{ $industry->name }}">🗑</button></form>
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
        const table = new DataTable('#industriesTable', {
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: { emptyTable: 'No industries found.' },
            order: [],
            columnDefs: [{
                orderable: false,
                targets: [0, 3]
            }]
        });
        $('#industriesTable').on('draw.dt', function() {
            table.column(0, { page: 'current' }).nodes().each(function(cell, index) {
                cell.textContent = index + 1;
            });
        }).trigger('draw.dt');
    });
</script>
@endpush