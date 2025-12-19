<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\DetailTransaksi;
use App\Models\Servis;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;


class TransaksiController extends Controller
{
    private function uid(): int
    {
        return (int) Auth::user()->id_users;
    }

    private function getCartItems()
    {
        return CartItem::with('servis')
            ->where('id_users', $this->uid())
            ->get();
    }

    private function mapCartForView($cartItems): array
    {
        $cart = [];
        foreach ($cartItems as $ci) {
            if (!$ci->servis) continue;

            $cart[$ci->id_servis] = [
                'nama_layanan' => $ci->servis->nama_layanan,
                'harga'        => (float) $ci->servis->harga,
                'quantity'     => (int) $ci->quantity,
                'image_url'    => $ci->servis->image_url,
            ];
        }
        return $cart;
    }

    private function calcCartSubtotal(array $cart): float
    {
        $subtotal = 0.0;
        foreach ($cart as $item) {
            $harga = (float) ($item['harga'] ?? 0);
            $qty   = (int) ($item['quantity'] ?? 0);
            if ($qty < 1) $qty = 1;
            $subtotal += $harga * $qty;
        }
        return $subtotal;
    }

    private function biayaLayanan(float $subtotal): float
    {
        $freeOver = (float) env('SERVICE_FEE_FREE_OVER', 0);
        if ($freeOver > 0 && $subtotal >= $freeOver) return 0.0;

        $percent = (float) env('SERVICE_FEE_PERCENT', 0);
        $minFee  = (float) env('SERVICE_FEE_MIN', 0);
        $maxFee  = (float) env('SERVICE_FEE_MAX', 0);

        $fee = ($percent / 100) * $subtotal;

        if ($minFee > 0) $fee = max($fee, $minFee);
        if ($maxFee > 0) $fee = min($fee, $maxFee);

        // optional: bulatkan ke ribuan
        $fee = ceil($fee / 1000) * 1000;

        return (float) $fee;
    }

    private function calcSummary(array $cart): array
    {
        $subtotal = $this->calcCartSubtotal($cart);
        $biayaLayanan = $this->biayaLayanan($subtotal);
        $total = $subtotal + $biayaLayanan;
        return [$subtotal, $biayaLayanan, $total];
    }

    private function generateInvoiceCode(): string
    {
        do {
            $code = 'INV-' . strtoupper(Str::random(8));
        } while (Transaksi::where('kode_invoice', $code)->exists());

        return $code;
    }

    /** GET /cart */
    public function cart()
    {
        $cartItems = $this->getCartItems();
        $cart = $this->mapCartForView($cartItems);
        [$subtotal, $biayaLayanan, $total] = $this->calcSummary($cart);

        return view('transaksi.cart', compact('cart', 'subtotal', 'biayaLayanan', 'total'));
    }

    /** POST /cart/add/{id_servis} */
    public function addToCart(Request $request, $id_servis)
    {
        $servis = Servis::findOrFail($id_servis);

        $qty = (int) $request->input('quantity', 1);
        if ($qty < 1) $qty = 1;

        $uid = $this->uid();

        $item = CartItem::where('id_users', $uid)
            ->where('id_servis', (int) $servis->id_servis)
            ->first();

        if ($item) {
            $item->quantity = (int) $item->quantity + $qty;
            $item->save();
        } else {
            CartItem::create([
                'id_users'  => $uid,
                'id_servis' => (int) $servis->id_servis,
                'quantity'  => $qty,
            ]);
        }

        $redirectTo = $request->input('redirect_to');
        if (is_string($redirectTo) && $redirectTo !== '') {
            return redirect($redirectTo)->with('success', 'Layanan ditambahkan ke keranjang.');
        }

        return redirect()->route('servis.index')->with('success', 'Layanan ditambahkan ke keranjang.');
    }

    /** POST /cart/remove/{id_servis} */
    public function removeFromCart($id_servis)
    {
        CartItem::where('id_users', $this->uid())
            ->where('id_servis', (int) $id_servis)
            ->delete();

        return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
    }

    /** GET /checkout */
    public function checkout()
    {
        $cartItems = $this->getCartItems();
        $cart = $this->mapCartForView($cartItems);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        [$subtotal, $biayaLayanan, $total] = $this->calcSummary($cart);

        return view('transaksi.checkout', compact('cart', 'subtotal', 'biayaLayanan', 'total'));
    }

    /** POST /checkout */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'tanggal_booking'   => 'required|date|after_or_equal:today',
            'alamat_pengerjaan' => 'required|string',
            'catatan_customer'  => 'nullable|string',
        ]);

        $uid = $this->uid();

        $cartItems = $this->getCartItems();
        $cart = $this->mapCartForView($cartItems);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        DB::beginTransaction();
        try {
            [, , $grandTotal] = $this->calcSummary($cart);

            $transaksi = Transaksi::create([
                'id_users'          => $uid,
                'kode_invoice'      => $this->generateInvoiceCode(),
                'tanggal_booking'   => $request->tanggal_booking,
                'alamat_pengerjaan' => $request->alamat_pengerjaan,
                'total_harga'       => $grandTotal,
                'status'            => 'pending',
                'catatan_customer'  => $request->catatan_customer,
            ]);

            foreach ($cartItems as $ci) {
                if (!$ci->servis) continue;

                $harga = (float) $ci->servis->harga;
                $qty   = (int) $ci->quantity;
                if ($qty < 1) $qty = 1;

                DetailTransaksi::create([
                    'id_transaksi'         => $transaksi->id_transaksi,
                    'id_servis'            => (int) $ci->id_servis,
                    'quantity'             => $qty,
                    'harga_saat_transaksi' => $harga,
                    'subtotal'             => $harga * $qty,
                ]);
            }

            CartItem::where('id_users', $uid)->delete();

            DB::commit();

            // ✅ Opsi 2: popup di halaman riwayat
            return redirect()->route('transaksi.index')->with('popup_success', true);
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('transaksi.index')->with('popup_error', true);
        }
    }

    /** GET /riwayat */
    public function index()
    {
        $uid = $this->uid();

        $transaksi = Transaksi::with('detail.servis')
            ->where('id_users', $uid)
            ->latest('id_transaksi')
            ->paginate(10);

        return view('transaksi.index', compact('transaksi'));
    }
    public function cancel($id_transaksi)
    {
        $uid = $this->uid();

        $t = Transaksi::where('id_transaksi', (int)$id_transaksi)
            ->where('id_users', $uid)
            ->firstOrFail();

        if (($t->status ?? '') !== 'pending') {
            return back()->with([
                'cancel_failed' => true,
                'cancel_reason' => 'status',
            ]);
        }

        if (!$t->created_at) {
            return back()->with([
                'cancel_failed' => true,
                'cancel_reason' => 'unknown',
            ]);
        }

        $diffMinutes = Carbon::now()->diffInMinutes(Carbon::parse($t->created_at));
        if ($diffMinutes > 30) {
            return back()->with([
                'cancel_failed' => true,
                'cancel_reason' => 'time_limit',
            ]);
        }

        $t->status = 'batal';
        $t->save();

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

}



    