<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Product List</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #E6F1FB; min-height: 100vh; }
        .nav { background: #042C53; padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between; }
        .nav-brand { color: #fff; font-size: 18px; font-weight: 700; letter-spacing: 0.5px; }
        .nav-brand span { color: #85B7EB; }
        .layout { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        h1 { font-size: 24px; font-weight: 700; color: #042C53; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; border: none; }
        .btn-primary { background: #185FA5; color: #fff; }
        .btn-primary:hover { background: #0C447C; }
        .btn-success { background: #0F6E56; color: #fff; font-size: 12px; padding: 5px 12px; }
        .btn-warning { background: #BA7517; color: #fff; font-size: 12px; padding: 5px 12px; }
        .btn-danger { background: #FCEBEB; color: #791F1F; border: 1px solid #F7C1C1; font-size: 12px; padding: 5px 12px; }
        .alert-success { background: #E6F1FB; border: 1px solid #85B7EB; color: #0C447C; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 1.25rem; font-weight: 500; }
        .card { background: #fff; border-radius: 12px; border: 1px solid #B5D4F4; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #042C53; }
        thead th { color: #B5D4F4; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; padding: 14px 16px; text-align: left; }
        tbody tr { border-bottom: 1px solid #E6F1FB; transition: background 0.15s; }
        tbody tr:hover { background: #F0F7FF; }
        tbody tr:last-child { border-bottom: none; }
        td { padding: 14px 16px; font-size: 13px; color: #042C53; vertical-align: middle; }
        .product-img { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #B5D4F4; }
        .no-img { width: 64px; height: 64px; background: #E6F1FB; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #378ADD; border: 1px solid #B5D4F4; }
        .price-badge { display: inline-block; background: #E6F1FB; color: #0C447C; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; border: 1px solid #85B7EB; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .empty-row td { text-align: center; padding: 3rem; color: #378ADD; font-size: 14px; }
    </style>
</head>
<body>
<nav class="nav">
    <span class="nav-brand">&#128722; Product<span>Manager</span></span>
    <a href="{{ route('products.index') }}" style="color:#85B7EB;font-size:13px;text-decoration:none;">Dashboard</a>
</nav>
<div class="layout">
    <div class="page-header">
        <h1>Product List</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    @if(session('success'))
        <div class="alert-success">&#10003; {{ session('success') }}</div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="product-img">
                            @else
                                <div class="no-img">No img</div>
                            @endif
                        </td>
                        <td style="font-weight:600;">{{ $product->name }}</td>
                        <td style="color:#378ADD;max-width:220px;">{{ Str::limit($product->description, 60) }}</td>
                        <td><span class="price-badge">&#8369; {{ number_format($product->price, 2) }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-success">View</a>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">No products found. Add your first product!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>