<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ShoeProduct;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Handles order creation, listing and viewing. Calculates totals and
 * updates stock when orders are placed.
 */
class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = ShoeProduct::all();
        $users = User::all();
        return view('orders.create', compact('products', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|array',
            'product_id.*' => 'required|exists:shoe_products,id',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
        ]);

        $productIds = $request->input('product_id', []);
        $quantities = $request->input('quantity', []);

        if (count($productIds) === 0) {
            return back()->withErrors(['product_id' => 'Please select at least one product.']);
        }

        DB::transaction(function () use ($request, $productIds, $quantities, &$order) {
            $order = Order::create([
                'user_id' => $request->user_id,
                'status' => 'Pending',
                'total_cost' => 0,
                'ordered_at' => now(),
            ]);

            $total = 0;

            foreach ($productIds as $index => $pid) {
                $qty = (int) ($quantities[$index] ?? 1);
                $product = ShoeProduct::findOrFail($pid);
                $unit = $product->price;
                $subtotal = $unit * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'shoe_product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
                // decrease stock
                if ($product->stock_quantity >= $qty) {
                    $product->decrement('stock_quantity', $qty);
                }
            }

            $order->total_cost = $total;
            $order->save();
        });

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }
}
