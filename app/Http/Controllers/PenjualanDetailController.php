<?php

namespace App\Http\Controllers;

use App\Models\PenjualanDetail;

use App\Models\PenjualanHeader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class PenjualanDetailController extends Controller
{
    public function destroy(Request $request, $kode)
    {
        DB::beginTransaction(); // Memulai transaksi database

        try {
            // Cari penjualan_detail berdasarkan kode
            $penjualanDetail = PenjualanDetail::where('kode', $kode)->firstOrFail();

            // Log penjualanDetail untuk memastikan data ditemukan
            Log::info('Penjualan Detail ditemukan: ', ['penjualanDetail' => $penjualanDetail]);

            // Cari penjualan_header yang terkait dengan penjualan_detail
            $penjualanHeader = PenjualanHeader::where('id', $penjualanDetail->penjualan_header_id)->first();
            
            // Log penjualanHeader untuk memastikan ditemukan
            Log::info('Penjualan Header ditemukan: ', ['penjualanHeader' => $penjualanHeader]);

            // Pastikan penjualanHeader ditemukan
            if (!$penjualanHeader) {
                throw new \Exception('Penjualan Header tidak ditemukan');
            }

            // Ambil pilihan gudang_asal dari penjualan_header
            $gudangAsal = $penjualanHeader->gudang_asal;  // Misalnya 1 untuk Gudang 1, 2 untuk Gudang 2, dll.

            // Log informasi gudang yang dipilih
            Log::info('Gudang asal yang dipilih: ', ['gudangAsal' => $gudangAsal]);

            // Ambil data produk dari penjualan_detail
            $produk = $penjualanDetail->produk;

            // Tentukan nama tabel gudang berdasarkan pilihan gudang_asal
            $gudangTable = '';
            if ($gudangAsal == "gudang_1") {
                $gudangTable = 'xtb_gudang1';  // Gudang 1
            } elseif ($gudangAsal == "gudang2") {
                $gudangTable = 'xtb_gudang2';  // Gudang 2
            } elseif ($gudangAsal == "gudang3") {
                $gudangTable = 'xtb_gudang3';  // Gudang 3
            }

            // Log nama tabel gudang yang digunakan
            Log::info('Tabel Gudang yang dipilih: ', ['gudangTable' => $gudangTable]);

            // Periksa apakah tabel gudang yang sesuai ada
            if ($gudangTable) {
                // Cari stok di tabel gudang yang sesuai
                $stok = DB::table($gudangTable)->where('kode_barang', $produk->kode)->first();

                // Log stok yang ditemukan
                Log::info('Stok yang ditemukan di gudang: ', ['stok' => $stok]);

                if ($stok) {
                    // Update stok di tabel yang sesuai
                    DB::table($gudangTable)
                        ->where('kode_barang', $produk->kode)
                        ->update(['stok' => $stok->stok + $penjualanDetail->jumlah]);

                    // Log bahwa stok berhasil diperbarui
                    Log::info('Stok berhasil diperbarui di tabel: ', ['gudangTable' => $gudangTable]);
                } else {
                    throw new \Exception('Stok tidak ditemukan di gudang yang dipilih');
                }
            } else {
                throw new \Exception('Gudang tidak ditemukan');
            }

            // Hapus penjualan_detail setelah stok diperbarui
            $penjualanDetail->delete();

            // Log bahwa penghapusan berhasil
            Log::info('Penjualan Detail berhasil dihapus: ', ['penjualanDetail' => $penjualanDetail]);

            // Commit transaksi jika semuanya berjalan lancar
            DB::commit();

            // Kembalikan response sukses
            return response()->json(['message' => 'Data berhasil dihapus dan stok diperbarui']);
        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi kesalahan
            DB::rollback();

            // Log error untuk debugging
            Log::error('Terjadi kesalahan saat menghapus data: ' . $e->getMessage());

            // Kembalikan response error dengan detail kesalahan
            return response()->json(['message' => 'Terjadi kesalahan saat menghapus data', 'error' => $e->getMessage()], 500);
        }
    }
}



