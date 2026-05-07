@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Add Payment for Order #{{ $order->id }}</h1>
  <p><strong>Order total:</strong> {{ number_format($order->total_cost,2) }}</p>
  <form method="POST" action="{{ route('payments.store') }}" class="mt-4">
    @csrf
    <input type="hidden" name="order_id" value="{{ $order->id }}" />
    <div class="mb-2">
      <label>Amount</label>
      <input type="number" step="0.01" name="amount" class="border p-2 w-full" required />
    </div>
    <div class="mb-2">
      <label>Method</label>
      <input name="method" class="border p-2 w-full" />
    </div>
    <div>
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Submit Payment</button>
      <a href="{{ route('payments.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
  </form>
</div>
@endsection
