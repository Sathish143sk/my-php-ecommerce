<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Shopping Cart - MyStore</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top py-1">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand d-flex align-items-center fs-3" href="{{ route('home') }}">
      <i class="bi bi-shop me-2"></i> MyStore
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapse Content -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Center Search -->
      <form class="d-flex mx-auto w-50">
        <input class="form-control px-3 py-2 fs-5" type="search" placeholder="Search..." aria-label="Search">
      </form>

      <!-- Right Links -->
      <ul class="navbar-nav ms-auto align-items-center fs-5">
        <!-- Account -->
        <li class="nav-item dropdown me-4">
          <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            Account
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
            <li><a class="dropdown-item" href="{{ route('profile') }}">My Profile</a></li>
            <li><a class="dropdown-item" href="{{ route('public.orders.index') }}">My Orders</a></li>
            @guest
            <li><a class="dropdown-item" href="{{ route('public.login.form') }}">User Login</a></li>
            @else
            <li>
              <a class="dropdown-item" href="#"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            </li>
            <form id="logout-form" action="{{ route('public.logout') }}" method="POST">@csrf</form>
            @endguest
          </ul>
        </li>

        <!-- Cart -->
        <li class="nav-item position-relative">
          <a href="{{ route('cart.index') }}" class="nav-link d-flex align-items-center">
            <i class="bi bi-cart4 me-1"></i> Cart
            @if($cartCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              {{ $cartCount }}
            </span>
            @endif
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Cart Page -->
<div class="container" style="padding-top: 120px; min-height: 70vh;">
  <h2 class="mb-4">Your Shopping Cart</h2>

  @if (count($cartItems ?? []) > 0)

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @php $total = 0; @endphp
      @foreach ($cartItems as $item)
      @php $subtotal = $item->price * $item->quantity; $total += $subtotal; @endphp
      <tr>
        <td>{{ $item->product->name ?? 'Product' }}</td>
        <td>${{ number_format($item->price, 2) }}</td>
        <td>
          <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex">
            @csrf
            @method('PUT')
            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control w-50 me-2">
            <button class="btn btn-sm btn-primary" type="submit">Update</button>
          </form>
        </td>
        <td>${{ number_format($subtotal, 2) }}</td>
        <td>
          <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Remove</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <!-- Cart Total -->
  <div class="text-end">
    <h4>Total: <strong>${{ number_format($total, 2) }}</strong></h4>
    <a href="{{route('checkout_page')}}" class="btn btn-success btn-lg mt-2">Proceed to Checkout</a>
  </div>

  @else
  <div class="alert alert-info text-center py-5">Your cart is empty.</div>
  @endif

</div>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
  <div class="container">
    <div class="row">
      <!-- Contact Us -->
      <div class="col-md-3">
        <h5>Contact Us</h5>
        <p><i class="bi bi-envelope"></i> support@vegease.in</p>
        <p><i class="bi bi-telephone"></i> +91-8888399994</p>
        <p><i class="bi bi-geo-alt"></i> Gurugram, Haryana 122016</p>
      </div>
      <!-- Company -->
      <div class="col-md-3">
        <h5>Company</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white">About</a></li>
          <li><a href="#" class="text-white">Media Coverage</a></li>
          <li><a href="#" class="text-white">Blog</a></li>
        </ul>
      </div>
      <!-- For You -->
      <div class="col-md-3">
        <h5>For You</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white">Contact Us</a></li>
          <li><a href="#" class="text-white">Privacy Policy</a></li>
          <li><a href="#" class="text-white">Terms and Conditions</a></li>
        </ul>
        <div class="mt-2">
          <a href="#" class="text-white me-2"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-white me-2"><i class="bi bi-twitter"></i></a>
          <a href="#" class="text-white me-2"><i class="bi bi-youtube"></i></a>
          <a href="#" class="text-white me-2"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
      <!-- Location -->
      <div class="col-md-3">
        <h5>Location</h5>
        <p>Dwarka</p>
        <p>Gurgaon</p>
        <p>Noida</p>
      </div>
    </div>
    <hr class="bg-light">
    <p class="text-center mb-0">&copy; 2025 VegEase. Powered by Egreen, India. All rights reserved.</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
