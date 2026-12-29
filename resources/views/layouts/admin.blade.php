<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - 360 Clients</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/360degreeinfo.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    <link href="{{ asset('css/datatables.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<aside class="sidebar offcanvas offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="sidebar-offcanvas-header offcanvas-header">
        <span id="adminSidebarLabel" class="visually-hidden">Admin navigation</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close navigation"></button>
    </div>
    <div class="brand"><img src="{{ asset('assets/images/360degreeinfo.webp') }}" alt="360 Degree Info"></div>
    <nav class="mt-3">
        <a class="side-link {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
        <div class="sidebar-section-title">Master</div>
        <a class="side-link {{ request()->routeIs('industries.*')?'active':'' }}" href="{{ route('industries.index') }}">◈ <span>Industries</span></a>
        <a class="side-link {{ request()->routeIs('categories.*')?'active':'' }}" href="{{ route('categories.index') }}">▤ <span>Categories</span></a>
        <div class="sidebar-section-title">Operations</div>
        <a class="side-link {{ request()->routeIs('clients.*')?'active':'' }}" href="{{ route('clients.index') }}">♙ <span>Clients</span></a>
    </nav>
</aside>
<main class="main">
    <header class="topbar">
        <div class="topbar-leading">
            <button class="btn btn-sm sidebar-toggle d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open navigation">☰</button>
            <strong class="text-secondary">@yield('title')</strong>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-secondary small">Welcome, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Logout</button></form>
        </div>
    </header>
    <section class="content">
        @if(session('success'))<div id="toastr-success" data-message="{{ session('success') }}"></div>@endif
        @if(session('error'))<div id="toastr-error" data-message="{{ session('error') }}"></div>@endif
        @if($errors->any())<div id="toastr-validation" data-message="{{ $errors->first() }}"></div>@endif
        @yield('content')
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
