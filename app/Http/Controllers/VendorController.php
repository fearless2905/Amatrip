<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Order;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:vendor-any');
    }

    public function index(Request $request)
    {
        $userId = Auth::id();
        $visitDate = $request->input('visit_date', now()->toDateString());

        $wisataIds = Wisata::where('user_id', $userId)->pluck('id');

        $orders = Order::whereIn('wisata_id', $wisataIds)->get();

        $filteredOrders = Order::whereIn('wisata_id', $wisataIds)
            ->whereDate('visit_date', $visitDate)
            ->where('status', 'paid')
            ->get();

        return view('vendor.home', [
            'totalWisata'   => $wisataIds->count(),
            'wisatas'       => Wisata::where('user_id', $userId)->get(),
            'orders'        => $orders,
            'filteredOrders'=> $filteredOrders,
            'totalPrice'    => $orders->where('status', 'paid')->sum('total_price'),
            'totalOrder'    => $orders->count(),
            'paidOrders'    => $orders->where('status', 'paid'),
            'visitDate'     => $visitDate,
            'i'             => (request()->input('page', 1) - 1) * 5
        ]);
    }

    // ===============================
    // PRODUK (INI YANG BENAR)
    // ===============================
    public function produk()
    {
        $userId = Auth::id();

        $wisatas = Wisata::where('user_id', $userId)->get();

        return view('vendor.produk.index', compact('wisatas'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }



    public function filterOrders(Request $request)
    {
        $vendorId = Auth::id();

        $orders = Order::whereHas('wisata', function ($q) use ($vendorId) {
                $q->where('user_id', $vendorId);
            })
            ->whereYear('created_at', $request->year)
            ->whereMonth('created_at', $request->month)
            ->where('status', 'paid')
            ->get();

        return view('vendor.pesanan.index', [
            'orders'     => $orders,
            'totalPrice' => $orders->sum('total_price')
        ]);
    }
}
