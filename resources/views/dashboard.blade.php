@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div class="dashboard-heading mb-4">
    <div>
        <span class="dashboard-eyebrow">Workspace overview</span>
        <h3 class="page-title mb-1">Dashboard</h3>
        <p class="text-secondary mb-0">Monitor your master data and client portfolio.</p>
    </div>
    <div class="dashboard-date">{{ now()->format('D, d M Y') }}</div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-4 col-md-6">
        <a href="{{ route('industries.index') }}" class="dashboard-stat dashboard-stat-indigo">
            <div class="dashboard-stat-icon">◈</div>
            <div><span>Total Industries</span><strong>{{ $industryCount }}</strong></div>
            <div class="dashboard-stat-arrow">→</div>
        </a>
    </div>
    <div class="col-xl-4 col-md-6">
        <a href="{{ route('categories.index') }}" class="dashboard-stat dashboard-stat-yellow">
            <div class="dashboard-stat-icon">▤</div>
            <div><span>Total Categories</span><strong>{{ $categoryCount }}</strong></div>
            <div class="dashboard-stat-arrow">→</div>
        </a>
    </div>
    <div class="col-xl-4 col-md-6">
        <a href="{{ route('clients.index') }}" class="dashboard-stat dashboard-stat-green">
            <div class="dashboard-stat-icon">♙</div>
            <div><span>Total Clients</span><strong>{{ $clientCount }}</strong></div>
            <div class="dashboard-stat-arrow">→</div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card dashboard-panel h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div><h5 class="mb-1">Quick actions</h5><p class="text-secondary small mb-0">Common tasks for managing your workspace.</p></div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4"><a class="dashboard-action" href="{{ route('clients.create') }}"><span>＋</span><div><strong>Add Client</strong><small>Create a new client record</small></div></a></div>
                    <div class="col-md-4"><a class="dashboard-action" href="{{ route('industries.create') }}"><span>＋</span><div><strong>Add Industry</strong><small>Create a new industry</small></div></a></div>
                    <div class="col-md-4"><a class="dashboard-action" href="{{ route('categories.create') }}"><span>＋</span><div><strong>Add Category</strong><small>Create a new category</small></div></a></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card dashboard-panel h-100">
            <div class="card-body p-4">
                <h5 class="mb-1">Data summary</h5>
                <p class="text-secondary small mb-4">Current master and client totals.</p>
                <div class="dashboard-summary-row"><span>Industries</span><strong>{{ $industryCount }}</strong></div>
                <div class="dashboard-summary-row"><span>Categories</span><strong>{{ $categoryCount }}</strong></div>
                <div class="dashboard-summary-row"><span>Clients</span><strong>{{ $clientCount }}</strong></div>
                <a href="{{ route('clients.index') }}" class="btn btn-primary w-100 mt-3">View clients</a>
            </div>
        </div>
    </div>
</div>
@endsection