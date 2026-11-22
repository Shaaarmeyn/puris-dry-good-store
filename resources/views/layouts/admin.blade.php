
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') - Puri' Dry Good Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0,0,0,0.08);
        }

        /* BRAND */
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 5px 0 28px;
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #e5bd70;
            color: #172554;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 800;
            line-height: 1.4;
            letter-spacing: 0.4px;
        }

        .brand-name span {
            color: #e5bd70;
        }

        /* MENU */
        .menu-title {
            font-size: 10px;
            color: #94a3b8;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 22px 12px 11px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            border-left: 3px solid transparent;
            transition: 0.25s ease;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.09);
            color: white;
            transform: translateX(3px);
        }

        .sidebar a.active {
            background: rgba(229,189,112,0.16);
            color: #f0cd88;
            border-left: 3px solid #e5bd70;
        }

        .menu-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
        }

        /* ACCOUNT AND LOGOUT */
        .account-section {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout-form {
            margin-top: 22px;
        }

        .logout-form button {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #dc3545;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: 0.25s ease;
        }

        .logout-form button:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .page-content {
            padding: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
            }

            .page-content {
                padding: 20px;
            }
        }

        @media (max-width: 560px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .account-section {
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <!-- BRAND -->
        <div class="brand">
            <div class="brand-icon">🏪</div>

            <div class="brand-name">
                PURI' <span>DRY GOOD</span><br>
                STORE
            </div>
        </div>

        <!-- MAIN MENU -->
        <div class="menu-title">MAIN MENU</div>

        <nav class="sidebar-nav">

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('products.index') }}"
               class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="menu-icon">📦</span>
                Products
            </a>

            <a href="{{ route('categories.index') }}"
               class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="menu-icon">🗂️</span>
                Categories
            </a>

            <a href="{{ route('stock-movements.index') }}"
               class="{{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                <span class="menu-icon">🔄</span>
                Stock Movements
            </a>
            <a href="{{ route('sales.index') }}"
   class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
    <span class="menu-icon">🛒</span>
    Sales Management
</a>

            <a href="{{ route('reports.index') }}"
               class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="menu-icon">📊</span>
                Reports
            </a>

            <a href="{{ route('activity-logs.index') }}"
               class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                <span class="menu-icon">📋</span>

                Activity Logs
            </a>
            <a href="{{ route('users.index') }}"
   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
    <span class="menu-icon">👥</span>
    User Management
</a>

        </nav>

        <!-- ACCOUNT -->
        <div class="account-section">

            <div class="menu-title">ACCOUNT</div>

            <nav class="sidebar-nav">

                <a href="{{ route('profile.edit') }}"
                   class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <span class="menu-icon">👤</span>
                    My Account
                </a>

            </nav>

            <!-- LOGOUT -->
            <form class="logout-form"
                  action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button type="submit">
                    <span>↪</span>
                    Logout
                </button>

            </form>

        </div>

    </aside>

    <main class="main-content">

        <section class="page-content">
            @yield('content')
        </section>

    </main>

</body>
</html>
