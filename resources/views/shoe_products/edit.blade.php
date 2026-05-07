@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Edit Shoe Product</h1>
  @if($errors->any())<div class="mb-4 p-2 bg-red-100 text-red-800 rounded">{{ implode(', ', $errors->all()) }}</div>@endif
  <form action="{{ route('shoe-products.update', $shoe_product) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')
    <div>
      <label class="block font-medium">Name</label>
      <input name="name" value="{{ old('name', $shoe_product->name) }}" class="border p-2 w-full" required />
    </div>
    <div>
      <label class="block">Brand</label>
      <input name="brand" value="{{ old('brand', $shoe_product->brand) }}" class="border p-2 w-full" />
    </div>
    <div class="grid grid-cols-3 gap-4">
      <div>
        <label>Category</label>
        <input name="category" value="{{ old('category', $shoe_product->category) }}" class="border p-2 w-full" />
      </div>
      <div>
        <label>Size</label>
        <input name="size" value="{{ old('size', $shoe_product->size) }}" class="border p-2 w-full" />
      </div>
      <div>
        <label>Color</label>
        <input name="color" value="{{ old('color', $shoe_product->color) }}" class="border p-2 w-full" />
      </div>
    </div>
    <div>
      <label>Stock Quantity</label>
      <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $shoe_product->stock_quantity) }}" class="border p-2 w-full" min="0" />
    </div>
    <div>
      <label>Price</label>
      <input type="number" step="0.01" name="price" value="{{ old('price', $shoe_product->price) }}" class="border p-2 w-full" />
    </div>
    <div>
      <label>Description</label>
      <textarea name="description" class="border p-2 w-full">{{ old('description', $shoe_product->description) }}</textarea>
    </div>
    <div>
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
      <a href="{{ route('shoe-products.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
  </form>
</div>
@endsection
