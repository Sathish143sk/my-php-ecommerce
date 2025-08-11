<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Vegetables - MyStore</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fs-2" href="{{ route('home') }}">
                <i class="bi bi-shop me-2"></i> MyStore
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex mx-auto w-50">
                    <input class="form-control px-4 py-2 fs-5" type="search" placeholder="Search"
                        aria-label="Search">
                </form>

                <ul class="navbar-nav ms-auto align-items-center fs-5">
                    <li class="nav-item dropdown me-4">
                        <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Account
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="accountDropdown">
                            @guest
                                <li><a class="dropdown-item" href="{{ route('public.login.form') }}">Login</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('public.orders.index') }}">My Orders</a></li>
                                <li>
                                    <a class="dropdown-item" href="#"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                </li>
                                <form id="logout-form" action="{{ route('public.logout') }}" method="POST">
                                    @csrf
                                </form>
                            @endguest
                        </ul>
                    </li>

                    <li class="nav-item position-relative">
                        <a href="{{ route('cart.index') }}" class="nav-link">
                            <i class="bi bi-cart4"></i> Cart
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

     <!-- Hero Section -->
    <div id="carouselExampleCaptions" class="carousel slide my-5 pt-5" data-bs-ride="carousel">
  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="https://cdn.vegease.in/home-page/LIVE/1732088901649_grM8g.png" class="d-block w-100" alt="Fresh Vegetables" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h5>Fresh Vegetables</h5>
        <p>Get farm-fresh vegetables delivered to your doorstep.</p>
        <a href="{{ route('category_page', ['id' => 1]) }}" class="btn btn-primary btn-sm">Shop Now</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="{{ asset('myimages/fruitimg.jpeg') }}" class="d-block w-100" alt="Fresh Fruits" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h5>Seasonal Fruits</h5>
        <p>Juicy and delicious fruits for every season.</p>
        <a href="{{ route('category_page', ['id' => 2]) }}" class="btn btn-success btn-sm">Explore Fruits</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="{{ asset('myimages/dairyimg.webp') }}" class="d-block w-100" alt="Dairy Products" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h5>Organic Dairy</h5>
        <p>Fresh milk, cheese, and more straight from the farm.</p>
        <a href="{{ route('category_page', ['id' => 3]) }}" class="btn btn-warning btn-sm">Shop Dairy</a>
      </div>
    </div>

    <!-- Slide 4 -->
    <div class="carousel-item">
      <img src="{{ asset('myimages/image.png') }}" class="d-block w-100" alt="Groceries" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h5>Organic Groceries</h5>
        <p>All your daily essentials in one place.</p>
        <a href="{{ route('category_page', ['id' => 4]) }}" class="btn btn-danger btn-sm">Shop Groceries</a>
      </div>
    </div>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


    <!-- Product Grid -->
    <div class="container" id="products">
    <h2 class="mb-4 text-center">{{ $category->name }}</h2>

    <div class="row row-cols-1 row-cols-md-6 g-4    ">
        @forelse ($products as $product)
            <div class="col">
                <div class="card h-100">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top"
                            style="height: 200px; object-fit: cover;" alt="{{ $product->name }}">
                    @else
                        <img src="https://via.placeholder.com/300x200" class="card-img-top"
                            style="height: 200px; object-fit: cover;" alt="No Image">
                    @endif

                    <div class="card-body text-center">
                        <h6 class="card-title">{{ $product->name }}</h6>
                        <p class="fw-bold mb-2">₹{{ number_format($product->price, 2) }}</p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="price" value="{{ $product->price }}">
                            <button type="submit" class="btn btn-primary btn-sm">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No products found in this category.</p>
        @endforelse
    </div>
</div>


    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} MyStore. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
