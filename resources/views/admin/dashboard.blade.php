    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Admin Dashboard</title>

        <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


        <!-- Icons (optional) -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


        <style>
            body {
                min-height: 100vh;
                display: flex;
            }
            .sidebar {
                width: 250px;
                background: #343a40;
                color: #fff;
                flex-shrink: 0;
            }
            .sidebar a {
                color: #adb5bd;
                text-decoration: none;
                display: block;
                padding: 10px 20px;
            }
            .sidebar a:hover {
                background: #495057;
                color: #fff;
            }
            .content {
                flex-grow: 1;
                padding: 20px;
                background: #f8f9fa;
            }
            .navbar {
                background: #fff;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
        </style>
    </head>
    <body>
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column p-3">
            <h4 class="mb-4">Admin Panel</h4>
            <a href="{{route('admin.dashboard')}}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{route('admin.publicuser.index')}}"><i class="bi bi-people"></i> Users</a>
            <a href="{{route('admin.categories.index')}}"><i class="bi bi-box-seam"></i> Catagery</a>
            <a href="{{route('admin.products.index')}}"><i class="bi bi-box-seam"></i> Products</a>
            <a href="{{ route('admin.orders.index') }}"><i class="bi bi-cart"></i> Orders</a>
            <a href="{{route('admin.users.index')}}"><i class="bi bi-gear"></i> Settings</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-danger mt-4 w-100" type="submit">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Navbar -->
            <!-- Navbar -->
    <nav class="navbar navbar-expand navbar-light mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Dashboard</span>

            <div class="d-flex align-items-center">
                <span class="me-3">Welcome, Admin</span>

                <!-- Admin Icon with Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-4"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        @auth
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        @else
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.login.form') }}">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Login
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </nav>


            <div class="container">
    <h1 class="mb-4">Welcome to your Admin Dashboard</h1>
    <p class="mb-5">This is a simple, clean starting point. Add charts, tables, or widgets here.</p>

    <div class="row row-cols-1 row-cols-md-4 g-4">

        <!-- Users Card -->
        <div class="col">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                    <h5 class="card-title mt-2">Users</h5>
                    <p class="fs-3 mb-0">{{ $userCount }}</p>
                    <p class="card-text">Manage all registered users.</p>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="col">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-bag-check-fill fs-1 text-success"></i>
                    <h5 class="card-title mt-2">Orders</h5>
                    <p class="fs-3 mb-0">{{ $orderCount }}</p>
                    <p class="card-text">View and process orders.</p>
                </div>
            </div>
        </div>

        <!-- Categories Card -->
        <div class="col">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-tags-fill fs-1 text-warning"></i>
                    <h5 class="card-title mt-2">Categories</h5>
                    <p class="fs-3 mb-0">{{ $categoryCount }}</p>
                    <p class="card-text">Manage product categories.</p>
                </div>
            </div>
        </div>

        <!-- Products Card -->
        <div class="col">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-box-seam fs-1 text-danger"></i>
                    <h5 class="card-title mt-2">Products</h5>
                    <p class="fs-3 mb-0">{{ $productCount }}</p>
                    <p class="card-text">Generate sales and reports.</p>
                </div>
            </div>
        </div>

    </div>
</div>


        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
