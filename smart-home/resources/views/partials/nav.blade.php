<nav class="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-title">SmartHome</div>
    <div class="sidebar-subtitle">Device Store</div>
  </div>

  <ul class="sidebar-menu">
    <li><a class="sidebar-link" href="{{ route('dashboard') }}">Dashboard</a></li>
    <li><a class="sidebar-link" href="{{ route('home') }}">Products</a></li>
    <li><a class="sidebar-link" href="{{ route('cart.index') }}">Cart</a></li>
    <li><a class="sidebar-link" href="{{ route('orders.index') }}">My Orders</a></li>

    @auth
      <li>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="sidebar-link logout">Logout</button>
        </form>
      </li>
    @else
      <li><a class="sidebar-link" href="{{ route('login') }}">Login</a></li>
    @endauth
  </ul>
</nav>
