<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="{{ route('products.store') }}" method="POST">
 @csrf
 <label for="name">Product Name:</label>
   <input type="text" name="name" id="name" required>
     <br>
        <label for="description">Description:</label>
        <input type="text" name="description" id="description" required>
        <br>
        <label for="price">Price:</label>
        <input type="number" name="price" id="price" required>
        <br>
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required>
        <br>
     <button type="submit">Create Product</button>
   </form>




</body>
</html>