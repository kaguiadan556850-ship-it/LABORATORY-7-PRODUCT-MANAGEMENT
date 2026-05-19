<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Edit Product</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #E6F1FB; min-height: 100vh; }
        .nav { background: #042C53; padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between; }
        .nav-brand { color: #fff; font-size: 18px; font-weight: 700; }
        .nav-brand span { color: #85B7EB; }
        .layout { max-width: 680px; margin: 2rem auto; padding: 0 1.5rem; }
        .back-link { display: inline-flex; align-items: center; gap: 4px; font-size: 13px; color: #185FA5; text-decoration: none; margin-bottom: 1rem; font-weight: 500; }
        .card { background: #fff; border-radius: 12px; border: 1px solid #B5D4F4; padding: 2rem; }
        .card-header { border-bottom: 1px solid #E6F1FB; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        h1 { font-size: 22px; font-weight: 700; color: #042C53; }
        .card-header p { font-size: 13px; color: #378ADD; margin-top: 4px; }
        .alert-error { background: #FCEBEB; border: 1px solid #F7C1C1; color: #791F1F; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 1.25rem; }
        .alert-error ul { padding-left: 1rem; }
        .form-group { margin-bottom: 1.25rem; }
        label { font-size: 13px; color: #0C447C; font-weight: 600; display: block; margin-bottom: 6px; }
        input[type=text], input[type=number], textarea, input[type=file] { width: 100%; padding: 10px 14px; border: 1px solid #B5D4F4; border-radius: 8px; background: #F0F7FF; color: #042C53; font-size: 14px; font-family: 'Inter', sans-serif; }
        input[type=file] { padding: 8px; background: #E6F1FB; }
        textarea { min-height: 100px; resize: vertical; }
        input:focus, textarea:focus { outline: none; border-color: #378ADD; background: #fff; }
        .current-img { display: flex; align-items: center; gap: 12px; background: #E6F1FB; border: 1px solid #B5D4F4; border-radius: 8px; padding: 10px; margin-bottom: 8px; }
        .current-img img { width: 72px; height: 72px; object-fit: cover; border-radius: 8px; border: 1px solid #B5D4F4; }
        .current-img span { font-size: 12px; color: #378ADD; }
        .no-img-box { background: #E6F1FB; border: 1px solid #B5D4F4; border-radius: 8px; padding: 10px; font-size: 12px; color: #378ADD; margin-bottom: 8px; }
        .form-actions { display: flex; gap: 10px; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #E6F1FB; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; border: none; font-family: 'Inter', sans-serif; }
        .btn-warning { background: #BA7517; color: #fff; }
        .btn-warning:hover { background: #854F0B; }
        .btn-cancel { background: #E6F1FB; color: #0C447C; border: 1px solid #B5D4F4; }
    </style>
</head>
<body>
<nav class="nav">
    <span class="nav-brand">&#128722; Product<span>Manager</span></span>
</nav>
<div class="layout">
    <a href="{{ route('products.index') }}" class="back-link">&larr; Back to products</a>
    <div class="card">
        <div class="card-header">
            <h1>Edit product</h1>
            <p>Update the details for <strong>{{ $product->name }}</strong></p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="form-group">
                <label>Price (&#8369;)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}">
            </div>
            <div class="form-group">
                <label>Current Image</label>
                @if($product->image)
                    <div class="current-img">
                        <img src="{{ asset('storage/' . $product->image) }}">
                        <span>Current product image</span>
                    </div>
                @else
                    <div class="no-img-box">No image uploaded yet.</div>
                @endif
                <label style="margin-top:8px;">Replace Image</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-warning">&#8635; Update Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>