@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Orders</h1>
  <a href="{{ route('orders.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">Create Order</a>
  @if(session('success'))<div class="mb-4 p-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>@endif
  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border">
      <thead><tr class="bg-gray-100"><th class="p-2">#</th><th class="p-2">Customer</th><th class="p-2">Total</th><th class="p-2">Status</th><th class="p-2">Date</th><th class="p-2">Actions</th></tr></thead>
      <tbody>
        @foreach($orders as $order)
        <tr class="border-t">
          <td class="p-2">{{ $order->id }}</td>
          <td class="p-2">{{ $order->user?->name }}</td>
          <td class="p-2">{{ number_format($order->total_cost,2) }}</td>
          <td class="p-2">{{ $order->status }}</td>
          <td class="p-2">{{ $order->ordered_at }}</td>
          <td class="p-2"><a class="px-2 py-1 bg-gray-200 rounded" href="{{ route('orders.show', $order) }}">View</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
