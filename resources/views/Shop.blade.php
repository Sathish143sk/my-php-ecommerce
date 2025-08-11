<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shop - MyStore</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top py-2">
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

    <!-- Shop Page Content -->
    <div class="container my-5 pt-5">
        <!-- Centered Search Bar -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <form class="d-flex" role="search" method="GET" action="/search">
                    <input class="form-control me-2" type="search" name="query" placeholder="Search products..."
                        aria-label="Search">
                    <button class="btn btn-outline-primary" type="submit">Search</button>
                </form>
            </div>
        </div>

        <!-- Shop Heading -->
        <h2 class="text-center mb-4">Shop All Products</h2>

        <!-- Products Grid -->
        <div class="row row-cols-1 row-cols-md-4 g-4">
            <!-- Product Card 1 -->
            <table>
                <tr>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://cdn.grofers.com/cdn-cgi/image/f=auto,fit=scale-down,q=70,metadata=none,w=360/da/cms-assets/cms/product/47aacb59-7ce0-438a-9c8d-208e6901fef4.png"
                                class="card-img-top" style="height: 150px; object-fit: cover;" alt="Product 1">
                            <div class="card-body">
                                <h5 class="card-title">Product 1</h5>
                                <p class="card-text">Short description of Product 1.</p>
                                <p class="fw-bold">$29.99</p>
                                <a href="#" class="btn btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </tr>
                <!-- Product Card 2 -->
                <tr>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/200x150" class="card-img-top" alt="Product 1">
                            <div class="card-body">
                                <h5 class="card-title">Product 1</h5>
                                <p class="card-text">Short description of Product 1.</p>
                                <p class="fw-bold">$29.99</p>
                                <a href="#" class="btn btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </tr>
                <!-- Product Card 3 -->
                <tr>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/200x150" class="card-img-top" alt="Product 1">
                            <div class="card-body">
                                <h5 class="card-title">Product 1</h5>
                                <p class="card-text">Short description of Product 1.</p>
                                <p class="fw-bold">$29.99</p>
                                <a href="#" class="btn btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </tr>
                <!-- Product Card 4 -->
                <tr>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/200x150" class="card-img-top" alt="Product 1">
                            <div class="card-body">
                                <h5 class="card-title">Product 1</h5>
                                <p class="card-text">Short description of Product 1.</p>
                                <p class="fw-bold">$29.99</p>
                                <a href="#" class="btn btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </tr>
                <tr>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/200x150" class="card-img-top" alt="Product 1">
                            <div class="card-body">
                                <h5 class="card-title">Product 1</h5>
                                <p class="card-text">Short description of Product 1.</p>
                                <p class="fw-bold">$29.99</p>
                                <a href="#" class="btn btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </tr>
            </table>





            <!-- Add more product cards here -->
        </div>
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
                    <p><i class="bi bi-geo-alt"></i> 5th Floor, 362-363, Rao Gajraj Singh Marg, Phase IV,<br>
                        Udyog Vihar, Sector 18, Gurugram, Haryana 122016</p>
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

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>