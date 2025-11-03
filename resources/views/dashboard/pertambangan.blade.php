<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pertambangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* ==== RESPONSIVE REFLOW TABLE ==== */
        @media (max-width: 768px) {
            table thead {
                display: none;
                /* sembunyikan header di HP */
            }

            table,
            table tbody,
            table tr,
            table td {
                display: block;
                width: 100%;
            }

            table tr {
                margin-bottom: 1rem;
                border: 1px solid #e5e7eb;
                /* gray-200 */
                border-radius: 0.5rem;
                background-color: #f9fafb;
                /* gray-50 */
                padding: 0.5rem 0.75rem;
            }

            table td {
                padding: 0.4rem 0.5rem;
                text-align: left;
                position: relative;
            }

            table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #92400e;
                /* amber-700 */
                display: block;
                margin-bottom: 0.25rem;
            }
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-3xl font-bold text-center text-amber-700 mb-8">
            Dashboard Laporan Pertambangan
        </h1>

        <button
            class="p-3 text-[14px] bg-gray-100 text-slate-500 font-semibold py-3 rounded-xl transition-all duration-300 transform hover:scale-[1.02]"
            onclick="window.location.href = '/';">⟵ Log out</button>

        <div class="bg-white shadow-lg rounded-2xl p-4 sm:p-6">

            <table class="w-full border-collapse text-sm sm:text-base">
                <thead class="bg-amber-600 text-white">
                    <tr>
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">No Laporan</th>
                        <th class="p-3 text-left">Nama Lengkap</th>
                        <th class="p-3 text-left">Desa</th>
                        <th class="p-3 text-left">Nomor HP</th>
                        <th class="p-3 text-left">Isi Laporan</th>
                        <th class="p-3 text-left">Lampiran</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $index => $item)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-3" data-label="No">{{ $index + 1 }}</td>
                            <td class="p-3 font-semibold text-amber-700" data-label="No Laporan">{{ $item->no_laporan }}
                            </td>
                            <td class="p-3" data-label="Nama Lengkap">{{ $item->nama }}</td>
                            <td class="p-3" data-label="Desa">{{ $item->desa }}</td>
                            <td class="p-3" data-label="Nomor HP">{{ $item->nomor_hp }}</td>
                            <td class="p-3" data-label="Isi Laporan">{{ $item->isi_laporan }}</td>
                            <td class="p-3 space-y-1" data-label="Lampiran">
                                @if ($item->lampiran_foto)
                                    @php
                                        $fotoArray = json_decode($item->lampiran_foto, true);
                                    @endphp

                                    @if (is_array($fotoArray))
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($fotoArray as $foto)
                                                <a href="{{ asset('storage/' . $foto) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $foto) }}" alt="Lampiran Foto"
                                                        class="w-16 h-16 object-cover rounded-lg border border-gray-300 hover:scale-105 transition">
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <a href="{{ asset('storage/' . $item->lampiran_foto) }}" target="_blank"
                                            class="text-blue-600 underline block">Foto</a>
                                    @endif
                                @endif
                                @if ($item->lampiran_dokumen)
                                    <a href="{{ asset('storage/' . $item->lampiran_dokumen) }}" target="_blank"
                                        class="text-green-600 underline block">
                                        Dokumen
                                    </a>
                                @endif
                            </td>
                            <td class="p-3 space-x-2" data-label="Aksi">
                                {{-- Tombol Diterima --}}
                                <a href="{{ route('laporan.terima', ['bidang' => $bidang, 'id' => $item->id]) }}"
                                    class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm"
                                    onclick="return confirm('Tandai laporan ini sebagai diterima?')">
                                    ✔ Diterima
                                </a>

                                {{-- Tombol Hapus --}}
                                <a href="{{ route('laporan.hapus', ['bidang' => $bidang, 'id' => $item->id]) }}"
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm"
                                    onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                                    🗑 Hapus
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500 p-5">
                                Belum ada laporan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>
