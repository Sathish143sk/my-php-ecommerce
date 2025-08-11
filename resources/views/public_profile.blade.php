<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Profile - MyStore</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons (for cart & shop icon) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
      <div class="collapse navbar-collapse" id="navbarNav">
        <!-- Center search bar -->
        <form class="d-flex mx-auto w-50">
          <input class="form-control px-4 py-2 fs-5" type="search" placeholder="Search" aria-label="Search">
        </form>

        <!-- Right side -->
        <ul class="navbar-nav ms-auto align-items-center fs-5">
          <li class="nav-item dropdown me-4">
            <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              Account
            </a>
            <ul class="dropdown-menu" aria-labelledby="accountDropdown">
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
                <form id="logout-form" action="{{ route('public.logout') }}" method="POST">@csrf</form>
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

  <!-- Profile Page Content -->
  <div class="container my-5 pt-5 d-flex justify-content-center">
    <div class="card w-100" style="max-width: 600px;">
      <div class="card-body">
        <h2 class="mb-4 text-center">My Profile</h2>
        <h5 class="card-title">Hello, {{ $user->name }}</h5>
        <p class="card-text"><strong>Email:</strong> {{ $user->email }}</p>
        <p class="card-text"><strong>Registered on:</strong> {{ $user->created_at->format('d M Y') }}</p>

        <hr>

        <h5>Update Profile</h5>
        <form action="{{ route('profile.update') }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
          </div>

          <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
