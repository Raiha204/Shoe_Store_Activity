@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">{{ $shoe_product->name }}</h1>
  <div class="grid grid-cols-2 gap-4">
    <div>
      <p><strong>Brand:</strong> {{ $shoe_product->brand }}</p>
      <p><strong>Category:</strong> {{ $shoe_product->category }}</p>
      <p><strong>Size:</strong> {{ $shoe_product->size }}</p>
      <p><strong>Color:</strong> {{ $shoe_product->color }}</p>
    </div>
    <div>
      <p><strong>Stock:</strong> {{ $shoe_product->stock_quantity }}</p>
      <p><strong>Price:</strong> {{ number_format($shoe_product->price,2) }}</p>
      <p class="mt-4">{{ $shoe_product->description }}</p>
    </div>
  </div>
  <div class="mt-4">
    <a href="{{ route('shoe-products.index') }}" class="text-gray-600">Back to list</a>
  </div>
</div>
@endsection
