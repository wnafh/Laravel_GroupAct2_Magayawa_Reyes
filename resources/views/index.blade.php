<!DOCTYPE html>
<html>
<body>
        <h1>Add Product</h1>
    <form method="POST" action="products/store">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" required><br><br>
        <label>Category:</label>
        <input type="text" name="category" required><br><br>
        <label>Price:</label>
        <input type="number" name="price" required><br><br>
        <label>Stock:</label>
        <input type="number" name="stock" required><br><br>

        <button type="submit">Save</button>
    </form>
    <hr>
    <h1>Product List</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{$product->name}}</td>
            <td>{{$product->category}}</td>
            <td>{{$product->price}}</td>
            <td>{{$product->stock}}</td>
            <td>
                <a href="/products/edit/{{$product->id}}">Edit</a>
                |
                <a href="/products/delete/{{$product->id}}" onclick="return confirm('Are you sure you want to delete this Product?')">Delete</a>
            </td>
        </tr>
        @endforeach

    </table>
</body>
</html>