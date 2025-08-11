<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - MyStore</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">MyStore</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto me-3">
          <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('shop_page')}}">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('cart.index')}}">Cart</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{route('contact_page')}}">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Page -->
  <div class="container my-5">
    <h2 class="mb-4">Contact Us</h2>
    <p>Got a question? Send us a message and we'll get back to you as soon as possible.</p>

    <form method="POST" action="/contact">
      <!-- If using Laravel, add: @csrf -->
      <div class="mb-3">
        <label for="name" class="form-label">Your Name</label>
        <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Your Email</label>
        <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
      </div>

      <div class="mb-3">
        <label for="message" class="form-label">Your Message</label>
        <textarea name="message" class="form-control" id="message" rows="5" placeholder="Type your message" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
