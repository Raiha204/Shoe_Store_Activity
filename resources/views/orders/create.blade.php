@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Create Order</h1>
  @if($errors->any())<div class="mb-4 p-2 bg-red-100 text-red-800 rounded">{{ implode(', ', $errors->all()) }}</div>@endif
  <form method="POST" action="{{ route('orders.store') }}">
    @csrf
    <div class="mb-4">
      <label class="block">Customer</label>
      <select name="user_id" class="border p-2 w-full">
        @foreach($users as $u)
          <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
        @endforeach
      </select>
    </div>

    <h2 class="font-semibold mb-2">Products</h2>
    <div class="space-y-2">
      @foreach($products as $product)
      <div class="flex items-center space-x-4 border p-2">
        <div class="w-1/2">{{ $product->name }} — {{ $product->brand }} ({{ $product->category }})</div>
        <div class="w-1/6">Php {{ number_format($product->price,2) }}</div>
        <div class="w-1/6">
          <input type="checkbox" name="product_id[]" value="{{ $product->id }}" />
        </div>
        <div class="w-1/6">
          <input type="number" name="quantity[]" value="1" min="1" class="border p-1 w-20" />
        </div>
      </div>
      @endforeach
    </div>

    <div class="mt-4">
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Place Order</button>
      <a href="{{ route('orders.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
  </form>
</div>
@endsection
