<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $product->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #E6F1FB; min-height: 100vh; }
        .nav { background: #042C53; padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between; }
        .nav-brand { color: #fff; font-size: 18px; font-weight: 700; }
        .nav-brand span { color: #85B7EB; }
        .layout { max-width: 680px; margin: 2rem auto; padding: 0 1.5rem; }
        .back-link { display: inline-flex; align-items: center; gap: 4px; font-size: 13px; color: #185FA5; text-decoration: none; margin-bottom: 1rem; font-weight: 500; }
        .card { background: #fff; border-radius: 12px; border: 1px solid #B5D4F4; overflow: hidden; }
        .card-img { width: 100%; height: 260px; object-fit: cover; border-bottom: 1px solid #B5D4F4; }
        .no-img-banner { width: 100%; height: 160px; background: #E6F1FB; display: flex; align-items: center; justify-content: center; font-size: 14px; color: #378ADD; border-bottom: 1px solid #B5D4F4; }
        .card-body { padding: 1.75rem; }
        .product-name { font-size: 24px; font-weight: 700; color: #042C53; margin-bottom: 0.5rem; }
        .price-tag { display: inline-block; background: #042C53; color: #85B7EB; padding: 6px 16px; border-radius: 999px; font-size: 16px; font-weight: 700; margin-bottom: 1.25rem; }
        .divider { height: 1px; background: #E6F1FB; margin: 1.25rem 0; }
        .section-label { font-size: 11px; font-weight: 700; color: #378ADD; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .description { font-size: 14px; color: #185FA5; line-height: 1.8; }
        .card-footer { padding: 1rem 1.75rem; background: #F0F7FF; border-top: 1px solid #E6F1FB; display: flex; gap: 10px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; border: none; font-family: 'Inter', sans-serif; }
        .btn-primary { background: #185FA5; color: #fff; }
        .btn-warning { background: #BA7517; color: #fff; }
        .btn-danger { background: #FCEBEB; color: #791F1F; border: 1px solid #F7C1C1; }
        .btn-back { background: #E6F1FB; color: #0C447C; border: 1px solid #B5D4F4; }
    </style>
</head>
<body>
<nav class="nav">
    <span class="nav-brand">&#128722; Product<span>Manager</span></span>
</nav>
<div class="layout">
    <a href="{{ route('products.index') }}" class="back-link">&larr; Back to products</a>
    <div class="card">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" class="card-img">
        @else
            <div class="no-img-banner">No image available</div>
        @endif

        <div class="card-body">
            <div class="product-name">{{ $product->name }}</div>
            <div class="price-tag">&#8369; {{ number_format($product->price, 2) }}</div>
            <div class="divider"></div>
            <div class="section-label">Description</div>
            <div class="description">{{ $product->description }}</div>
        </div>

        <div class="card-footer">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">&#9998; Edit</a>
            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this product?')">&#128465; Delete</button>
            </form>
            <a href="{{ route('products.index') }}" class="btn btn-back">Back to list</a>
        </div>
    </div>
</div>
</body>
</html>