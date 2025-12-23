<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin Panel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
        }
        .sidebar {
            width: 230px;
            background-color: #212529;
            min-height: 100vh;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #343a40;
            color: #fff;
        }
        .content {
            flex: 1;
            padding: 25px;
            background-color: #f8f9fa;
        }
     
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
   <div class="sidebar">
    <h5 class="text-white text-center py-3 border-bottom">
        Admin Panel
    </h5>
    <a href="{{ route('dashboard.index') }}"
   class="{{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
   Dashboard
    </a>

    <a href="{{ route('classification.index') }}"
       class="{{ request()->routeIs('classification.*') ? 'active' : '' }}">
        Classifications
    </a>

    <a href="{{ route('category.index') }}"
       class="{{ request()->routeIs('category.*') ? 'active' : '' }}">
        Categories
    </a>

    <a href="{{ route('type.index') }}"
       class="{{ request()->routeIs('type.*') ? 'active' : '' }}">
        Types
    </a>
    <a href="{{ route('book.index') }}"
   class="{{ request()->routeIs('book.*') ? 'active' : '' }}">
   Books
    </a>

</div>

    <!-- Content -->
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
