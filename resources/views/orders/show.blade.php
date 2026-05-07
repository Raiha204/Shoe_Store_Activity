@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Order #{{ $order->id }}</h1>
  <p><strong>Customer:</strong> {{ $order->user?->name }} ({{ $order->user?->email }})</p>
  <p><strong>Status:</strong> {{ $order->status }}</p>
  <p><strong>Ordered At:</strong> {{ $order->ordered_at }}</p>
  <h2 class="mt-4 font-semibold">Items</h2>
  <table class="min-w-full bg-white border mt-2">
    <thead><tr class="bg-gray-100"><th class="p-2">Product</th><th class="p-2">Qty</th><th class="p-2">Unit</th><th class="p-2">Subtotal</th></tr></thead>
    <tbody>
      @foreach($order->items as $item)
      <tr class="border-t">
        <td class="p-2">{{ $item->product?->name }}</td>
        <td class="p-2">{{ $item->quantity }}</td>
        <td class="p-2">{{ number_format($item->unit_price,2) }}</td>
        <td class="p-2">{{ number_format($item->subtotal,2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div class="mt-4"><strong>Total:</strong> {{ number_format($order->total_cost,2) }}</div>
  <div class="mt-4">
    <a href="{{ route('payments.create', $order) }}" class="px-3 py-1 bg-green-600 text-white rounded">Add Payment</a>
    <a href="{{ route('orders.index') }}" class="ml-2 text-gray-600">Back to list</a>
  </div>
</div>
@endsection
