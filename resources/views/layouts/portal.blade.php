
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Dashboard') - Puff N Clouds</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            background: #172554;
            color: white;
            padding: 25px 15px;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .menu-label {
            font-size: 11px;
            color: #94a3b8;
            padding: 10px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 5px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 8px;
            min-height: 500px;
        }

        @media(max-width: 700px) {
            .sidebar { width: 180px; }
            .main { margin-left: 180px; padding: 12px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="menu-label">Main Menu</div>

@if(auth()->user()->role === 'admin')

    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('products.index') }}"
       class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
        Products
    </a>

    <a href="{{ route('categories.index') }}"
       class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
        Categories
    </a>

    <a href="{{ route('stock-movements.index') }}"
       class="{{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
        Stock Movements
    </a>

    <a href="{{ route('reports.index') }}"
       class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
        Reports
    </a>

@elseif(auth()->user()->role === 'staff')

    <a href="{{ route('staff.dashboard') }}"
       class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
        Staff Dashboard
    </a>

    <a href="{{ route('products.index') }}"
       class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
        Products
    </a>
<a href="{{ route('sales.index') }}"
   class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
    Sales Management
</a>
    <a href="{{ route('profile.edit') }}"
       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
        My Account
    </a>

@endif

</aside>
<main class="main">

    <div class="topbar">
    <strong>@yield('page-heading', 'Portal')</strong>

    <div style="display: flex; align-items: center; gap: 15px;">
        <span>
            {{ auth()->user()->name }}
            ({{ ucfirst(auth()->user()->role) }})
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                style="background: #dc2626; color: white; border: none; padding: 9px 15px; border-radius: 5px; cursor: pointer;">
                Logout
            </button>
        </form>
    </div>
</div>
    <section class="content">
        @yield('content')
    </section>

</main>

</body>
</html>
