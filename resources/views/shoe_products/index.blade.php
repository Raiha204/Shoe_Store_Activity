@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Shoe Products</h1>
  <a href="{{ route('shoe-products.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">Add Product</a>
  @if(session('success'))<div class="mb-4 p-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>@endif
  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border">
      <thead><tr class="bg-gray-100"><th class="p-2 text-left">Name</th><th class="p-2">Brand</th><th class="p-2">Category</th><th class="p-2">Size</th><th class="p-2">Stock</th><th class="p-2">Price</th><th class="p-2">Actions</th></tr></thead>
      <tbody>
        @foreach($products as $p)
        <tr class="border-t">
          <td class="p-2"><a class="text-blue-600" href="{{ route('shoe-products.show', $p) }}">{{ $p->name }}</a></td>
          <td class="p-2">{{ $p->brand }}</td>
          <td class="p-2">{{ $p->category }}</td>
          <td class="p-2">{{ $p->size }}</td>
          <td class="p-2">{{ $p->stock_quantity }}</td>
          <td class="p-2">{{ number_format($p->price,2) }}</td>
          <td class="p-2 space-x-2">
            <a class="px-2 py-1 bg-gray-200 rounded" href="{{ route('shoe-products.edit', $p) }}">Edit</a>
            <form class="inline" action="{{ route('shoe-products.destroy', $p) }}" method="POST">@csrf @method('DELETE')<button class="px-2 py-1 bg-red-500 text-white rounded" onclick="return confirm('Delete product?')">Delete</button></form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
