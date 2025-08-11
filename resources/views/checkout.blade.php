<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Proceed to Checkout</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">

        <h1 class="mb-4 text-center">Checkout</h1>

        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Order Summary -->
        <div class="card mb-4">
          <div class="card-header">
            Order Summary
          </div>
          <div class="card-body">
            @if(count($cartItems) > 0)
              <ul class="list-group mb-3">
                @foreach ($cartItems as $item)
                  <li class="list-group-item d-flex justify-content-between">
                    <div>
                      <h6 class="my-0">{{ $item['name'] }}</h6>
                      <small class="text-muted">Qty: {{ $item['quantity'] }}</small>
                    </div>
                    <span class="text-muted">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                  </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between">
                  <strong>Total</strong>
                  <strong>${{ number_format($total, 2) }}</strong>
                </li>
              </ul>
            @else
              <p>Your cart is empty.</p>
            @endif
          </div>
        </div>

        <!-- Checkout Form -->
        <div class="card">
          <div class="card-header">
            Shipping & Payment
          </div>
          <div class="card-body">
            <form action="{{ route('place_order') }}" method="POST">
              @csrf

              <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="Your Name">
              </div>

              <div class="mb-3">
                <label for="address" class="form-label">Shipping Address</label>
                <textarea id="address" name="address" class="form-control" rows="3" required placeholder="Your Address"></textarea>
              </div>

              <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select id="payment_method" name="payment_method" class="form-select" required>
                  <option value="cod">Cash on Delivery</option>
                  <option value="card">Credit/Debit Card</option>
                </select>
              </div>

              <button type="submit" class="btn btn-success w-100">Place Order</button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
