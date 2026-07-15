<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
    <h1>Edit Product</h1>
    <form action="{{ route('products.update', ['id' => $product->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Name:</label>
        <input type="text" name="name" value="{{ $product->name }}" required>
        <br>
        <label for="description">Description:</label>
        <textarea name="description" required>{{ $product->description }}</textarea>
        <br>
        <label for="price">Price:</label>
        <input type="number" name="price" value="{{ $product->price }}" step="0.01" required>
        <br>
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" value="{{ $product->quantity }}" required>
        <br>
        <button type="submit">Update Product</button>
</body>
</html>