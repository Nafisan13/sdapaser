{{-- resources/views/lapor.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Laporan Masyarakat</title>
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- SweetAlert2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gradient-to-br from-green-50 to-emerald-100 min-h-screen flex justify-center items-center p-6">

    <div id="lapor-container"
        class="w-full max-w-2xl bg-white shadow-xl rounded-2xl p-8 transform transition-all duration-700 opacity-0 scale-90">

        <h1 class="text-2xl font-bold text-emerald-700 text-center">FORMULIR</h1>
        <h1 class="text-md font-bold text-emerald-700 mb-6 text-center">Laporan Masyarakat</h1>

        <button
            class="p-3 text-[14px] bg-gray-100 text-slate-500 font-semibold py-3 rounded-xl transition-all duration-300 transform hover:scale-[1.02]"
            onclick="window.location.href = '/';">⟵ Kembali ke Beranda</button>

        {{-- Notifikasi jika laporan berhasil --}}
        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#059669'
                    });
                });
            </script>
        @endif

        {{-- Notifikasi jika error --}}
        @if (session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: '{{ session('error') }}',
                        confirmButtonColor: '#d33'
                    });
                });
            </script>
        @endif

        <form id="laporForm" action="{{ route('store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-5 mt-5">
            @csrf

            {{-- No Laporan --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">No Laporan</label>
                <input type="text" name="no_laporan" value="{{ 'LPR-' . strtoupper(Str::random(6)) }}" readonly
                    class="w-full border border-gray-300 rounded-lg p-3 bg-gray-100 focus:ring-2 focus:ring-emerald-400 outline-none">
            </div>

            {{-- Nama Lengkap --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required placeholder="Masukkan nama lengkap Anda"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 outline-none">
            </div>

            {{-- Desa / Kelurahan --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Desa / Kelurahan</label>
                <input type="text" name="desa" required placeholder="Contoh: Tanah Grogot"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 outline-none">
            </div>

            {{-- Bidang Masalah --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Bidang Masalah</label>
                <select name="bidang" required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 outline-none">
                    <option value="" disabled selected>Pilih bidang masalah</option>
                    <option value="bidang 1">Bidang 1 - Pertambangan & Lingkungan Hidup</option>
                    <option value="bidang 2">Bidang 2 - Pertanian, Kehutanan & Kelautan</option>
                    <option value="bidang 3">Bidang 3 - Energi & Air</option>
                </select>
            </div>

            {{-- Nomor HP / WA --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP / WA</label>
                <input type="number" name="nomor_hp" required placeholder="Contoh: 081234567890"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 outline-none">
            </div>

            {{-- Isi Laporan --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Isi Laporan</label>
                <textarea name="isi_laporan" rows="4" required placeholder="Tuliskan laporan Anda di sini..."
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 outline-none"></textarea>
            </div>

            {{-- Lampiran Foto (3 file maksimum) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Lampiran Foto (Maksimal 3 Gambar,
                    Opsional)</label>
                <input type="file" name="lampiran_foto[]" accept="image/*" multiple
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 outline-none"
                    onchange="if(this.files.length > 3){ alert('Maksimal hanya 3 gambar!'); this.value=''; }">
                <p class="text-xs text-gray-500 mt-1">Anda dapat memilih hingga 3 gambar.</p>
            </div>

            {{-- Lampiran Dokumen --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Lampiran Dokumen (Opsional)</label>
                <input type="file" name="lampiran_dokumen" accept=".pdf,.doc,.docx"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-emerald-400 outline-none">
            </div>

            {{-- Tombol Kirim --}}
            <div class="pt-4">
                <button type="submit" id="btnKirim"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl transition-all duration-300 transform hover:scale-[1.02]">
                    Kirim Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- Animasi & SweetAlert2 --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Animasi form saat dimuat
            const formContainer = document.getElementById('lapor-container');
            setTimeout(() => {
                formContainer.classList.remove('opacity-0', 'scale-90');
                formContainer.classList.add('opacity-100', 'scale-100');
            }, 100);

            const btnKirim = document.getElementById('btnKirim');
            const form = document.getElementById('laporForm');

            btnKirim.addEventListener('click', (e) => {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    e.preventDefault();
                    return;
                }

                Swal.fire({
                    title: 'Kirim Laporan?',
                    text: "Apakah Anda sudah yakin dengan isi laporan ini?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#059669',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, kirim sekarang',
                    cancelButtonText: 'Periksa lagi'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Laporan Dikirim!',
                            text: 'Terima kasih, laporan Anda akan segera diproses.',
                            icon: 'success',
                            timer: 2500,
                            showConfirmButton: false
                        });
                        setTimeout(() => form.submit(), 800);
                    } else {
                        e.preventDefault();
                    }
                });

                e.preventDefault();
            });
        });
    </script>

</body>

</html>
