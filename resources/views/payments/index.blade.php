@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Payments</h1>
  @if(session('success'))<div class="mb-4 p-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>@endif
  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border">
      <thead><tr class="bg-gray-100"><th class="p-2">#</th><th class="p-2">Order</th><th class="p-2">Amount</th><th class="p-2">Status</th><th class="p-2">Paid At</th></tr></thead>
      <tbody>
        @foreach($payments as $payment)
        <tr class="border-t">
          <td class="p-2">{{ $payment->id }}</td>
          <td class="p-2">#{{ $payment->order_id }}</td>
          <td class="p-2">{{ number_format($payment->amount,2) }}</td>
          <td class="p-2">{{ $payment->status }}</td>
          <td class="p-2">{{ $payment->paid_at }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-4">{{ $payments->links() }}</div>
</div>
@endsection
