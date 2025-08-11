<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4">Order Details</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Order ID: #{{ $order->id }}</h5>
            <p><strong>Name:</strong> {{ $order->name }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>
            <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Order Total:</strong> ₹{{ number_format($order->total, 2) }}</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5>Items</h5>
        </div>
        <div class="card-body">
            @if(count($order->items) > 0)
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            {{-- If you have category --}}
                            {{-- <th>Category</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                            {{-- If you store category, show here --}}
                            {{-- <td>{{ $item->product->category->name ?? '-' }}</td> --}}
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <p>No items found for this order.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

