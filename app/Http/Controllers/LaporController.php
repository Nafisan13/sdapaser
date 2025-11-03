<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\LaporanPertambangan;
use App\Models\LaporanPertanian;
use App\Models\LaporanEnergi;
use Illuminate\Support\Facades\Log;
use App\Helpers\FonnteHelper;

class LaporController extends Controller
{
    /**
     * Simpan laporan dari form publik
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
            'bidang' => 'required',
            'nomor_hp' => 'required|string|max:20',
            'isi_laporan' => 'required|string',
            'lampiran_foto.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'lampiran_dokumen' => 'nullable|mimes:pdf,doc,docx|max:5120'
        ]);

        $noLaporan = 'LPR-' . strtoupper(substr(uniqid(), -6));

        $data = [
            'no_laporan' => $noLaporan,
            'nama' => $request->nama_lengkap,
            'desa' => $request->desa,
            'nomor_hp' => $request->nomor_hp,
            'isi_laporan' => $request->isi_laporan,
            'status' => 'Menunggu Verifikasi',
        ];

        // === Upload Multi Foto ===
        if ($request->hasFile('lampiran_foto')) {
            $fotoPaths = [];

            foreach ($request->file('lampiran_foto') as $foto) {
                if ($foto->isValid()) {
                    $path = $foto->store('lampiran/foto', 'public');
                    $fotoPaths[] = $path;
                }
            }

            // Simpan dalam bentuk JSON
            $data['lampiran_foto'] = json_encode($fotoPaths);
        }

        // === Upload Dokumen Tunggal ===
        if ($request->hasFile('lampiran_dokumen')) {
            $data['lampiran_dokumen'] = $request->file('lampiran_dokumen')->store('lampiran/dokumen', 'public');
        }

        // === Simpan ke tabel sesuai bidang ===
      switch (strtolower($request->bidang)) {
        case 'pertambangan':
        case 'bidang 1':
            LaporanPertambangan::create($data);
            break;

        case 'pertanian':
        case 'bidang 2':
            LaporanPertanian::create($data);
            break;

        case 'energi':
        case 'bidang 3':
            LaporanEnergi::create($data);
            break;

        default:
            return back()->with('error', 'Bidang tidak valid!');
    }


        return redirect('/lapor')->with('success', 'Laporan berhasil dikirim!');
    }

    /**
     * Menandai laporan sebagai diterima
     */

   public function terima($bidang, $id)
{
    $model = $this->getModelByBidang($bidang);
    $laporan = $model::find($id);

    if (!$laporan) {
        return back()->with('error', 'Laporan tidak ditemukan.');
    }

    // Ubah status laporan jadi diterima
    $laporan->status = 'Diterima';
    $laporan->save();

    // === Kirim notifikasi via Fonnte ===
    if (!empty($laporan->nomor_hp)) {
        $pesan = "Halo *{$laporan->nama}*,\n\n"
            . "Laporan Anda di bidang *{$bidang}* telah *DITERIMA* oleh admin ✅\n\n"
            . "Terima kasih sudah melapor melalui sistem pelaporan kami.\n\n"
            . "- Tim Admin Bidang {$bidang}";

        $response = FonnteHelper::sendMessage($laporan->nomor_hp, $pesan);

        // Cek apakah pesan berhasil dikirim
        if (isset($response['status']) && $response['status'] === true) {
            return back()->with('success', 'Laporan diterima dan notifikasi berhasil dikirim.');
        } else {
            return back()->with('warning', 'Laporan diterima, tetapi notifikasi gagal dikirim.');
        }
    }

    return back()->with('success', 'Laporan diterima tanpa nomor HP pelapor.');
}




    /**
     * Menghapus laporan
     */
    public function hapus($bidang, $id)
    {
        $model = $this->getModelByBidang($bidang);
        $laporan = $model::find($id);

        if (!$laporan) {
            return back()->with('error', 'Laporan tidak ditemukan.');
        }

        // Hapus lampiran foto & dokumen dari storage
        if (!empty($laporan->lampiran_foto)) {
            $fotos = json_decode($laporan->lampiran_foto, true);
            foreach ($fotos as $foto) {
                Storage::disk('public')->delete($foto);
            }
        }

        if (!empty($laporan->lampiran_dokumen)) {
            Storage::disk('public')->delete($laporan->lampiran_dokumen);
        }

        $laporan->delete();

        return back()->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Fungsi bantu untuk menentukan model sesuai bidang
     */
    private function getModelByBidang($bidang)
    {
        switch (strtolower($bidang)) {
            case 'pertambangan':
                return LaporanPertambangan::class;
            case 'pertanian':
                return LaporanPertanian::class;
            case 'energi':
                return LaporanEnergi::class;
            default:
                abort(404, 'Bidang tidak ditemukan');
        }
    }


    /**
 * Kirim pesan WhatsApp via API Fonnte
 */
    private function kirimPesanFonnte($nomor, $pesan)
    {
        $apiKey = env('FONNTE_API_KEY');

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $nomor,
                'message' => $pesan,
            ],
            CURLOPT_HTTPHEADER => [
                "Authorization: $apiKey"
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        // Opsional: bisa kamu log hasil response-nya ke laravel.log
        Log::info('Fonnte Response: ' . $response);
    }

}
