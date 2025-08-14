<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function checkout()
    {
       
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You need to log in or register to proceed to checkout.');
        }

        $cart = session()->get('cart', []);
        $total = array_reduce($cart, function ($sum, $item) {
            return $sum + ($item['price'] * $item['quantity']);
        }, 0);

        return view('checkouts.checkout', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
    {
       
        $data = $request->validate([
            'payment_method' => 'required',
         
        ]);

        $cart = session('cart', []);
        $total = array_reduce($cart, function ($sum, $item) {
            return $sum + ($item['price'] * $item['quantity']);
        }, 0);

        $order = Order::create([
            'user_id' => Auth::id(),
            'payment_method' => $data['payment_method'],
            'card_number' => $request->card_number ?? null,
            'd17_card_number' => $request->d17_card_number ?? null,
            'paypal_email' => $request->paypal_email ?? null,
            'paid_at' => now(),
            'total' => $total,
            'payment_details' => json_encode([
                'card_number' => $request->card_number ?? null,
                'd17_card_number' => $request->d17_card_number ?? null,
                'paypal_email' => $request->paypal_email ?? null,
            ]),
        ]);

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product && $product->quantity >= $item['quantity']) {
              
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
              
                $product->decrement('quantity', $item['quantity']);
            }
        }

       
        session()->forget('cart');

        return redirect()->route('orders.receipt', $order->id);
    }

    public function show($id)
    {
        $order = Order::with('products')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function receipt(Order $order)
    {
        return view('orders.receipt', compact('order'));
    }

    public function downloadPdf(Order $order)
    {
        $pdf = Pdf::loadView('orders.receipt_pdf', compact('order'));
        return $pdf->download('receipt_'.$order->id.'.pdf');
    }
}