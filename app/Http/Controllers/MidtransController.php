<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    /**
     * Membuat Snap Token Midtrans untuk pembayaran DP 50% atau Pelunasan 50%.
     */
    public function buatSnapToken(Pembayaran $pembayaran)
    {
        $pesanan = $pembayaran->pesanan()->with(['user', 'produk'])->first();

        if (!$pesanan || $pesanan->user_id !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if ($pembayaran->status === 'lunas') {
            return response()->json(['message' => 'Tagihan ini sudah lunas.'], 400);
        }

        if ($pesanan->status === 'dibatalkan') {
            return response()->json(['message' => 'Pesanan sudah dibatalkan.'], 400);
        }

        $serverKey = config('midtrans.server_key');
        if (!$serverKey) {
            return response()->json(['message' => 'MIDTRANS_SERVER_KEY belum diatur di file .env.'], 500);
        }

        // Buat order_id unik tiap percobaan agar Midtrans tidak menolak duplicate order_id
        $orderId = 'AF-' . $pembayaran->id . '-' . ($pembayaran->jenis_pembayaran === 'dp_50' ? 'DP' : 'PL') . '-' . time();

        $namaItem = ($pembayaran->jenis_pembayaran === 'dp_50' ? 'DP 50% ' : 'Pelunasan 50% ')
            . ($pesanan->produk->nama_produk ?? 'Furnitur Custom');

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $pembayaran->jumlah_bayar,
            ],
            'item_details' => [
                [
                    'id' => (string) $pembayaran->id,
                    'price' => (int) $pembayaran->jumlah_bayar,
                    'quantity' => 1,
                    'name' => mb_substr($namaItem, 0, 50),
                ],
            ],
            'customer_details' => [
                'first_name' => $pesanan->user->name,
                'email' => $pesanan->user->email,
                'phone' => $pesanan->user->no_hp ?? '',
                'billing_address' => [
                    'address' => $pesanan->user->alamat ?? '',
                ],
            ],
            'enabled_payments' => [
                'gopay', 'shopeepay', 'other_qris',
                'bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel',
                'credit_card', 'indomaret', 'alfamart',
            ],
        ];

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->post(config('midtrans.snap_url'), $payload);

            if (!$response->successful()) {
                Log::error('Midtrans Snap gagal', ['body' => $response->body()]);
                return response()->json([
                    'message' => 'Gagal menghubungi Midtrans. Periksa koneksi internet dan Server Key di .env.',
                ], 502);
            }

            $data = $response->json();
            $snapToken = $data['token'] ?? null;

            if (!$snapToken) {
                return response()->json(['message' => 'Snap token tidak diterima dari Midtrans.'], 502);
            }

            $pembayaran->update([
                'metode_pembayaran' => 'midtrans',
                'midtrans_order_id' => $orderId,
                'snap_token' => $snapToken,
                'midtrans_status' => 'pending',
            ]);

            return response()->json([
                'snap_token' => $snapToken,
                'order_id' => $orderId,
                'jumlah' => (int) $pembayaran->jumlah_bayar,
            ]);
        } catch (\Throwable $e) {
            Log::error('Midtrans exception: ' . $e->getMessage());
            return response()->json([
                'message' => 'Tidak dapat terhubung ke layanan pembayaran Midtrans saat ini. Pastikan koneksi internet Anda stabil lalu coba lagi.',
            ], 500);
        }
    }

    /**
     * Sinkronisasi status transaksi langsung ke API Midtrans (berguna di localhost tanpa webhook publik).
     */
    public function cekStatus(Pembayaran $pembayaran)
    {
        $pesanan = $pembayaran->pesanan;
        if (!$pesanan || (!Auth::user()->isAdmin() && $pesanan->user_id !== Auth::id())) {
            abort(403);
        }

        if (!$pembayaran->midtrans_order_id) {
            return back()->with('error', 'Pembayaran ini belum memiliki transaksi Midtrans.');
        }

        $serverKey = config('midtrans.server_key');
        $url = config('midtrans.api_base_url') . '/' . $pembayaran->midtrans_order_id . '/status';

        try {
            $response = Http::withBasicAuth($serverKey, '')->acceptJson()->get($url);

            if (!$response->successful()) {
                return back()->with('error', 'Status transaksi belum ditemukan di Midtrans. Silakan selesaikan pembayaran.');
            }

            $trx = $response->json();
            $this->terapkanStatusMidtrans($pembayaran, $trx);

            if ($pembayaran->fresh()->status === 'lunas') {
                return back()->with('success', 'Pembayaran ' . $pembayaran->labelJenis() . ' berhasil diverifikasi LUNAS melalui Midtrans!');
            }

            return back()->with('error', 'Status di Midtrans saat ini: ' . strtoupper($trx['transaction_status'] ?? 'pending') . '.');
        } catch (\Throwable $e) {
            Log::warning('Cek status Midtrans gagal: ' . $e->getMessage());
            return back()->with('error', 'Koneksi ke Midtrans sedang lambat atau terputus. Silakan coba beberapa saat lagi.');
        }
    }

    /**
     * Endpoint webhook / HTTP Notification dari server Midtrans.
     */
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (!hash_equals($expected, (string) $signatureKey)) {
            return response()->json(['message' => 'Signature tidak valid'], 403);
        }

        $pembayaran = Pembayaran::where('midtrans_order_id', $orderId)->first();
        if (!$pembayaran) {
            return response()->json(['message' => 'Pembayaran tidak ditemukan'], 404);
        }

        $this->terapkanStatusMidtrans($pembayaran, $request->all());

        return response()->json(['message' => 'OK']);
    }

    /**
     * Memperbarui status pembayaran & progres pesanan berdasarkan respons Midtrans.
     */
    private function terapkanStatusMidtrans(Pembayaran $pembayaran, array $trx): void
    {
        $status = $trx['transaction_status'] ?? 'pending';
        $fraud = $trx['fraud_status'] ?? null;
        $tipe = $trx['payment_type'] ?? null;

        $update = [
            'midtrans_status' => $status,
            'tipe_bayar_midtrans' => $tipe,
        ];

        $isPaid = ($status === 'settlement') || ($status === 'capture' && ($fraud === 'accept' || $fraud === null));

        if ($isPaid) {
            $update['status'] = 'lunas';
            $update['tanggal_bayar'] = $pembayaran->tanggal_bayar ?? now();
            $update['catatan_admin'] = null;
        } elseif ($status === 'pending') {
            $update['status'] = 'menunggu_verifikasi';
        } elseif (in_array($status, ['deny', 'expire', 'cancel'], true)) {
            $update['status'] = 'belum_bayar';
            $update['catatan_admin'] = 'Transaksi Midtrans ' . strtoupper($status) . '. Silakan ulangi pembayaran.';
        }

        $pembayaran->update($update);

        if ($isPaid && $pembayaran->jenis_pembayaran === 'dp_50') {
            $pesanan = $pembayaran->pesanan;
            if ($pesanan && $pesanan->status === 'menunggu_dp') {
                $pesanan->update(['status' => 'proses_produksi']);
            }
        }
    }
}
