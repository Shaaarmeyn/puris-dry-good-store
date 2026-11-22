
<nav style="background: #1e293b; padding: 15px; margin-bottom: 20px;">

    @if(auth()->user()->role === 'admin')

        <a href="{{ route('dashboard') }}"
           style="color: white; margin-right: 20px;">
            Dashboard
        </a>

        <a href="{{ route('products.index') }}"
           style="color: white; margin-right: 20px;">
            Products
        </a>

        <a href="{{ route('products.create') }}"
           style="color: white; margin-right: 20px;">
            + Add Product
        </a>

        <a href="{{ route('categories.index') }}"
           style="color: white; margin-right: 20px;">
            Categories
        </a>

        <a href="{{ route('stock-movements.index') }}"
           style="color: white; margin-right: 20px;">
            Stock Movements
        </a>

        <a href="{{ route('reports.index') }}"
           style="color: white;">
            Reports
        </a>

    @elseif(auth()->user()->role === 'staff')

        <a href="{{ route('staff.dashboard') }}"
           style="color: white; margin-right: 20px;">
            Staff Dashboard
        </a>

        <a href="{{ route('products.index') }}"
           style="color: white; margin-right: 20px;">
            Products
        </a>

        <a href="{{ route('profile.edit') }}"
           style="color: white;">
            My Account
        </a>

    @endif

</nav>
