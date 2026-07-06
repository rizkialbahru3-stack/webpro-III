<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;
use Illuminate\Support\Facades\Http;
use Midtrans\Snap;
use Midtrans\Config;

class OrderPesananController extends Controller
{
    
    
public function statusProses()
{
    $order = Order::whereIn('status', ['Paid', 'Kirim'])
        ->orderBy('id', 'desc')
        ->get();
        

    return view('backend.v_pesanan.proses', [
        'judul' => 'Pesanan',
        'subJudul' => 'Pesanan Proses',
        'index' => $order
    ]);
}

    public function statusSelesai()
    {
        // backend
        $order = Order::where('status', 'Selesai')
            ->orderBy('id', 'desc')
            ->get();

        return view('backend.v_pesanan.selesai', [
            'judul'    => 'Pesanan',
            'subJudul' => 'Pesanan Proses',
            'judul'    => 'Data Transaksi',
            'index'    => $order
        ]);
    }

    public function statusDetail($id)
    {
        $order = Order::findOrFail($id);

        return view('backend.v_pesanan.detail', [
            'judul'    => 'Pesanan',
            'subJudul' => 'Pesanan Proses',
            'judul'    => 'Data Transaksi',
            'order'    => $order,
        ]);
    }

    public function statusUpdate(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $rules = [
            'alamat' => 'required',
        ];

        if ($request->status != $order->status) {
            $rules['status'] = 'required';
        }

        if ($request->noresi != $order->noresi) {
            $rules['noresi'] = 'required';
        }

        if ($request->pos != $order->pos) {
            $rules['pos'] = 'required';
        }

        $validatedData = $request->validate($rules);

        Order::where('id', $id)->update($validatedData);

        return redirect()
            ->route('pesanan.proses')
            ->with('success', 'Data berhasil diperbaharui');
    }

    public function addToCart($id)
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $produk = Produk::findOrFail($id);

        $order = Order::firstOrCreate(
            [
                'customer_id' => $customer->id,
                'status'      => 'pending'
            ],
            [
                'total_harga' => 0
            ]
        );

        $orderItem = OrderItem::firstOrCreate(
            [
                'order_id'  => $order->id,
                'produk_id' => $produk->id
            ],
            [
                'quantity' => 1,
                'harga'    => $produk->harga
            ]
        );

        if (!$orderItem->wasRecentlyCreated) {
            $orderItem->quantity++;
            $orderItem->save();
        }

        $order->total_harga += $produk->harga;
        $order->save();

        return redirect()
            ->route('order.cart')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function viewCart()
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $order = Order::where('customer_id', $customer->id)
            ->where('status', 'pending', 'paid')
            ->first();

        if ($order) {
            $order->load('orderItems.produk');
        }

        return view('v_order.cart', compact('order'));
    }

    public function updateCart(Request $request, $id)
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $order = Order::where('customer_id', $customer->id)
            ->where('status', 'pending')
            ->first();

        if ($order) {
            $orderItem = $order->orderItems()
                ->where('id', $id)
                ->first();

            if ($orderItem) {
                $quantity = $request->input('quantity');

                if ($quantity > $orderItem->produk->stok) {
                    return redirect()
                        ->route('order.cart')
                        ->with('error', 'Jumlah produk melebihi stok yang tersedia');
                }

                $order->total_harga -= $orderItem->harga * $orderItem->quantity;

                $orderItem->quantity = $quantity;
                $orderItem->save();

                $order->total_harga += $orderItem->harga * $orderItem->quantity;
                $order->save();
            }
        }

        return redirect()
            ->route('order.cart')
            ->with('success', 'Jumlah produk berhasil diperbarui');
    }

    public function checkout()
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $order = Order::where('customer_id', $customer->id)
            ->where('status', 'pending')
            ->first();

        // kurangi stok
        if ($order) {
            foreach ($order->orderItems as $item) {
                $produk = $item->produk;

                if ($produk->stok >= $item->quantity) {
                    $produk->stok -= $item->quantity;
                    $produk->save();
                } else {
                    return redirect()
                        ->route('order.cart')
                        ->with('error', 'Stok produk ' . $produk->nama_produk . ' tidak mencukupi');
                }
            }

            $order->status = 'completed';
            $order->save();
        }

        return redirect()
            ->route('order.history')
            ->with('success', 'Checkout berhasil');
    }

    public function orderHistory()
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $statuses = ['Paid', 'Kirim', 'Selesai'];

        $orders = Order::where('customer_id', $customer->id)
            ->whereIn('status', $statuses)
            ->orderBy('id', 'desc')
            ->get();

        return view('v_order.history', compact('orders'));
    }

    public function removeFromCart(Request $request, $id)
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $order = Order::where('customer_id', $customer->id)
            ->where('status', 'pending')
            ->first();

        if ($order) {
            $orderItem = OrderItem::where('order_id', $order->id)
                ->where('produk_id', $id)
                ->first();

            if ($orderItem) {
                $order->total_harga -= $orderItem->harga * $orderItem->quantity;

                $orderItem->delete();

                if ($order->total_harga <= 0) {
                    $order->delete();
                } else {
                    $order->save();
                }
            }
        }

        return redirect()
            ->route('order.cart')
            ->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    // ongkir
    public function getProvinces()
    {
        $response = Http::withHeaders([
            'key' => env('RAJAONGKIR_API_KEY')
        ])->get(env('RAJAONGKIR_BASE_URL') . '/province');

        return response()->json($response->json());
    }

    public function getCities(Request $request)
    {
        $provinceId = $request->input('province_id');

        $response = Http::withHeaders([
            'key' => env('RAJAONGKIR_API_KEY')
        ])->get(env('RAJAONGKIR_BASE_URL') . '/city', [
            'province' => $provinceId
        ]);

        return response()->json($response->json());
    }

    public function getCost(Request $request)
    {
        $origin = $request->input('origin');
        $destination = $request->input('destination');
        $weight = $request->input('weight');
        $courier = $request->input('courier');

        $response = Http::withHeaders([
            'key' => env('RAJAONGKIR_API_KEY')
        ])->post(env('RAJAONGKIR_BASE_URL') . '/cost', [
            'origin'      => $origin,
            'destination' => $destination,
            'weight'      => $weight,
            'courier'     => $courier,
        ]);

        return response()->json($response->json());
    }

    public function selectShipping(Request $request)
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $order = Order::where('customer_id', $customer->id)
            ->where('status', 'pending')
            ->first();

        if (!$order || $order->orderItems->count() == 0) {
            return redirect()
                ->route('order.cart')
                ->with('error', 'Keranjang belanja kosong.');
        }

        return view('v_order.select_shipping', compact('order'));
    }

    public function updateongkir(Request $request)
    {
        $customer = Customer::where('user_id', Auth::id())->first();

        $order = Order::where('customer_id', $customer->id)
            ->where('status', 'pending')
            ->first();

        if ($order) {
            $order->kurir = $request->input('kurir');
            $order->layanan_ongkir = $request->input('layanan_ongkir');
            $order->biaya_ongkir = $request->input('biaya_ongkir');
            $order->estimasi_ongkir = $request->input('estimasi_ongkir');
            $order->total_berat = $request->input('total_berat');

            $order->alamat =
                $request->input('alamat') . ', <br>' .
                $request->input('city_name') . ', <br>' .
                $request->input('province_name');

            $order->pos = $request->input('pos');

            $order->save();

            return redirect()->route('order.selectpayment');
        }

        return back()->with('error', 'Gagal menyimpan data ongkir');
    }

    // dst...
}