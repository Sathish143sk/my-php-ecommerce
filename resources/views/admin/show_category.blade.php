<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Category Details</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $category->name }}</h5>
            <p class="card-text">{{ $category->description }}</p>

            @if ($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" width="200" alt="Category Image">
            @else
                <p>No Image Available</p>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary mt-3">Back to Categories</a>
</div>
</body>
</html>
