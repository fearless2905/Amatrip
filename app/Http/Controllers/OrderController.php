<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->get();
        return view('customer.orders', compact('orders'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'wisata_id' => 'required',
            'quantity' => 'required|numeric',
            'visit_date' => 'required',
            'total_price' => 'required',
        ]);

        $request->request->add(['status' => 'unpaid']);

        // Buat order_id unik untuk Midtrans
        $order_id_unique = 'ORDER-' . time() . '-' . rand(1000, 9999);
        $request->request->add(['order_id_unique' => $order_id_unique]);

        // Simpan order ke database
        $order = Order::create($request->all());

        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $order_id_unique,
                'gross_amount' => $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => Auth::user()->email,
            ],
            'item_details' => [
                [
                    'id' => $order->wisata_id,
                    'name' => $order->wisata->name,
                    'quantity' => $order->quantity,
                    'price' => $order->wisata->price,
                ]
            ],
        ];

        $snapToken = Snap::getSnapToken($params);
        return view('customer.order_summary', compact('snapToken','order'));
    }

    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {
                $order = Order::where('order_id_unique', $request->order_id)->first();

                if($order) {
                    switch ($request->payment_type) {
                        case 'credit_card':
                        case 'bank_transfer':
                        case 'qris':
                            $order->update(['status' => 'Paid']);
                            break;
                        default:
                            // jenis pembayaran lain bisa ditambahkan di sini
                            break;
                    }
                }
            }
        }
    }

    public function history()
    {
        $orders = Order::where('user_id', Auth::id())
                    ->where('status', 'Paid')
                    ->get();
        return view('customer.history', compact('orders'));
    }

    public function invoice($id)
    {
        $order = Order::findOrFail($id);
        return view('customer.order_detail', compact('order'));
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('customer.order_show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update($request->all());
        return redirect()->back()->with('success', 'Order updated successfully');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->back()->with('success', 'Order deleted successfully');
    }
}
