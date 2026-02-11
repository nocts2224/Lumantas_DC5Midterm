<form method="POST" action="/products">
    @csrf
    <input name="name" placeholder="Product Name">
    <input name="price" placeholder="Price">
    <button>Add</button>
</form>

<ul>
@foreach($products as $product)
    <li>{{ $product->name }} - ₱{{ $product->price }}</li>
@endforeach
</ul>
