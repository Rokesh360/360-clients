@extends('layouts.admin')
@section('title','Clients')
@section('content')
<div class="card">
  <div class="card-header page-card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 page-title">Clients</h5>
    <div class="page-card-actions d-flex gap-2">
      <a href="{{ route('clients.template') }}" class="btn btn-outline-secondary">Download Template</a>
      <form method="POST" action="{{ route('clients.import') }}" enctype="multipart/form-data" class="import-form d-flex gap-2">
        @csrf
        <input type="file" name="file" accept=".csv,.txt,text/csv" class="form-control form-control-sm" required>
        <button type="submit" class="btn btn-sm btn-primary text-nowrap">Bulk Import</button>
      </form>
      <a href="{{ route('clients.create') }}" class="btn btn-warning">+ Add Client</a>
    </div>
  </div>
  <div class="card-body">
    @error('file')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
    <form class="row g-2 mb-3" method="GET" action="{{ route('clients.index') }}">
      <div class="col-md-3"><select id="industryFilter" name="industry_id" class="form-select" data-placeholder="All Industries">
          <option value="">All industries</option>@foreach($industries as $industry)<option value="{{ $industry->id }}" @selected(request('industry_id')==$industry->id)>{{ $industry->name }}</option>@endforeach
        </select></div>
      <div class="col-md-3"><select id="categoryFilter" name="category_id" class="form-select" data-placeholder="All Categories">
          <option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id')==$category->id)>{{ $category->name }}</option>@endforeach
        </select></div>
      <div class="col-md-6 filter-actions d-flex gap-2"><button class="btn btn-primary">Apply Filters</button><a href="{{ route('clients.index') }}" class="btn btn-light">Reset</a><a class="btn btn-outline-secondary ms-auto" href="{{ route('clients.export',['industry_id'=>request('industry_id'),'category_id'=>request('category_id')]) }}">Export CSV</a></div>
    </form>
    <div class="data-table-wrapper">
      <table id="clientsTable" class="table table-hover align-middle">
        <thead>
          <tr>
            <th class="sno-col">S.No.</th>
            <th>Name</th>
            <th>Company</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Industry</th>
            <th>Category</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($clients as $client)<tr>
            <td class="sno-col">{{ $loop->iteration }}</td>
            <td><strong>{{ $client->name }}</strong></td>
            <td>{{ $client->company ?? '-' }}</td>
            <td>{{ $client->email ?? '-' }}</td>
            <td>{{ $client->phone ?? '-' }}</td>
            <td>{{ $client->industry->name }}</td>
            <td>{{ $client->category->name }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('clients.edit',$client) }}" title="Edit" aria-label="Edit {{ $client->name }}">✎</a>
              <form class="d-inline delete-record-form" data-record-name="{{ $client->name }}" method="POST" action="{{ route('clients.destroy',$client) }}">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete {{ $client->name }}">🗑</button></form>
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
    const table = new DataTable('#clientsTable', {
      pageLength: 10,
      lengthMenu: [10, 25, 50, 100],
      language: { emptyTable: 'No clients found.' },
      order: [],
      columnDefs: [{
        orderable: false,
        targets: [0, 7]
      }]
    });
    $('#clientsTable').on('draw.dt', function() {
      table.column(0, { page: 'current' }).nodes().each(function(cell, index) {
        cell.textContent = index + 1;
      });
    }).trigger('draw.dt');
  });
</script>
@endpush