<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

/**
 * Processes payments tied to orders and computes balance/status.
 */
class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $payments = Payment::with('order')->latest()->paginate(20);
        return view('payments.index', compact('payments'));
    }

    public function create(Order $order)
    {
        return view('payments.create', compact('order'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:255',
        ]);

        $order = Order::findOrFail($data['order_id']);

        DB::transaction(function () use ($order, $data, &$payment) {
            $prevPaid = (float) $order->payments()->sum('amount');
            $amount = (float) $data['amount'];
            $newPaid = $prevPaid + $amount;
            $balance = max(0, (float) $order->total_cost - $newPaid);
            $status = $newPaid >= $order->total_cost ? 'Paid' : ($newPaid > 0 ? 'Partial' : 'Unpaid');

            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $amount,
                'status' => $status,
                'balance' => $balance,
                'method' => $data['method'] ?? null,
                'paid_at' => now(),
            ]);
        });

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }
}
