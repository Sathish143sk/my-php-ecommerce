<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Orders - MyStore</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      padding-top: 110px; /* To prevent content from hiding under fixed navbar */
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top py-1">
    <div class="container">
      <!-- Brand with icon -->
      <a class="navbar-brand d-flex align-items-center fs-2" href="{{ route('home') }}">
        <i class="bi bi-shop me-2"></i> MyStore
      </a>

      <!-- Toggler for mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar content -->
      <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
        
        <!-- Center search bar -->
        <form class="d-flex mx-lg-auto my-2 my-lg-0 w-50">
          <input class="form-control px-4 py-2 fs-5" type="search" placeholder="Search" aria-label="Search">
        </form>

        <!-- Right side -->
        <ul class="navbar-nav align-items-center fs-5">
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
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                  </a>
                </li>
                <form id="logout-form" action="{{ route('public.logout') }}" method="POST" style="display: none;">@csrf</form>
              @endguest
            </ul>
          </li>

          <li class="nav-item position-relative">
            <a href="{{ route('cart.index') }}" class="nav-link">
              <i class="bi bi-cart4"></i> Cart
              @if(isset($cartCount) && $cartCount > 0)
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

  <!-- Orders Page -->
  <div class="container my-5">
    <h2 class="mb-4">My Orders</h2>

    @if ($orders->count())
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="table-dark">
            <tr>
              <th>Order ID</th>
              <th>Name</th>
              <th>Address</th>
              <th>Payment Method</th>
              <th>Status</th>
              <th>Total</th>
              <th>Items</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($orders as $order)
              <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->address }}</td>
                <td>{{ ucfirst($order->payment_method) }}</td>
                <td>
                  <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : 'success' }}">
                    {{ ucfirst($order->status) }}
                  </span>
                </td>
                <td>${{ number_format($order->total, 2) }}</td>
                <td>
                  <ul class="list-unstyled mb-0">
                    @foreach ($order->items as $item)
                      <li>{{ $item->product_name }} (Qty: {{ $item->quantity }}) - ${{ number_format($item->price, 2) }}</li>
                    @endforeach
                  </ul>
                </td>
                <td>
                  @if ($order->status == 'pending')
                    <form action="{{ route('cancel_order', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                      @csrf
                      @method('PUT')
                      <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                    </form>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="alert alert-info">You have no orders yet.</div>
    @endif

  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
      <div class="row">
        <!-- Company -->
        <div class="col-md-3">
          <h5>Company</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white">About</a></li>
            <li><a href="#" class="text-white">Media Coverage</a></li>
            <li><a href="#" class="text-white">Blog</a></li>
          </ul>
        </div>
        <!-- Contact Us -->
        <div class="col-md-3">
          <h5>Contact Us</h5>
          <p><i class="bi bi-envelope"></i> Mystrore@gmail.com</p>
          <p><i class="bi bi-telephone"></i> +91-6369854575</p>
          <p><i class="bi bi-geo-alt"></i> 5th Floor, 362-363, Rao Gajraj Singh Marg, Phase IV,<br> Udyog
            Vihar, Sector 18, Gurugram, Haryana 122016</p>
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
