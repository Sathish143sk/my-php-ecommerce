<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My E-Commerce Store</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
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

            <!-- Center Search Bar -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex mx-auto w-50">
                    <input class="form-control px-4 py-2 fs-5" type="search" placeholder="Search" aria-label="Search">
                </form>

                <!-- Right side: Account & Cart -->
                <ul class="navbar-nav ms-auto align-items-center fs-4">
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
                            <li><a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            </li>
                            <form id="logout-form" action="{{ route('public.logout') }}" method="POST">@csrf</form>
                            @endguest
                        </ul>
                    </li>

                    <li class="nav-item position-relative">
                        <a href="{{ route('cart.index') }}" class="nav-link">
                            <i class="bi bi-cart4"></i>
                            Cart
                            @if($cartCount > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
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


    <!-- Categories Section -->
<div class="container my-5">
  <h2 class="mb-4 text-center">Categories</h2>
  <div class="row row-cols-1 row-cols-md-4 g-4">
    @forelse ($categories as $category)
      <div class="col">
        <div class="card h-100">
          <img 
            src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/360x200?text=' . $category->name }}"
            class="card-img-top"
            alt="{{ $category->name }}"
            style="height: 200px; object-fit: cover;">

          <div class="card-body text-center">
            <h6 class="card-title">{{ $category->name }}</h6>
            <a href="{{ route('category_page', ['id' => $category->id]) }}"
              class="btn btn-outline-primary btn-sm">
              Shop Now
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="col">
        <p class="text-center">No categories available.</p>
      </div>
    @endforelse
  </div>
</div>


    <!-- Featured Products -->

    <div class="container">
        <h2 class="mb-4 text-center">Featured Products</h2>
        <div class="row row-cols-1 row-cols-md-6 g-4">
            @forelse ($products as $product)
            <div class="col">
                <div class="card h-100">
                    @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top"
                        style="height: 200px; object-fit: cover; " alt="{{ $product->name }}" loading="lazy">
                    @else
                    <img src="https://via.placeholder.com/150x150" class="card-img-top"
                        style="height: 150px; object-fit: cover;" alt="No Image" loading="lazy">
                    @endif

                    <div class="card-body text-center">
                        <h6 class="card-title text-truncate" style="max-width: 100%;">{{ $product->name }}</h6>
                        <p class="fw-bold mb-2">${{ number_format($product->price, 2) }}</p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="price" value="{{ $product->price }}">
                            <button type="submit" class="btn btn-primary btn-sm"
                                aria-label="Add {{ $product->name }} to cart">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center w-100">No products available.</p>
            @endforelse
        </div>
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
                <!-- Contact Us -->
                <div class="col-md-3">
                    <h5>Contact Us</h5>
                    <p><i class="bi bi-envelope"></i> support@vegease.in</p>
                    <p><i class="bi bi-telephone"></i> +91-8888399994</p>
                    <p><i class="bi bi-geo-alt"></i> 5th Floor, 362-363, Rao Gajraj Singh Marg, Phase IV,<br> Udyog
                        Vihar, Sector 18, Gurugram, Haryana 122016</p>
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