@php
    // Format detik menjadi "1 j 5 m 20 d"
    $fmt = function ($d) {
        if ($d === null) {
            return '-';
        }
        $d = (int) round($d);

        return ($d >= 3600 ? floor($d / 3600).' j ' : '').floor(($d % 3600) / 60).' m '.($d % 60).' d';
    };

    $maksSelisih = max(1, (int) ($ringkasan['maks_selisih'] ?? 1));
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Jawaban Siswa</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>
            @endif

            {{-- Kartu identitas siswa + nilai --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap gap-3 items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $sesi->user->name }}</h3>
                        <p class="text-sm text-gray-500">
                            NIS {{ $sesi->user->username }} &middot; Kelas {{ $sesi->user->kelas?->nama ?? '-' }}
                            &middot; {{ $ujian->judul }}
                        </p>
                        <div class="text-xs text-gray-500 mt-2">
                            Mulai: {{ $sesi->mulai_at->format('d M Y H:i:s') }}<br>
                            Selesai: {{ $sesi->selesai_at?->format('d M Y H:i:s') ?? 'Masih mengerjakan' }}<br>
                            Durasi: <span class="font-semibold text-gray-700">{{ $fmt($durasiTotal) }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold text-gray-900">
                            {{ $sesi->nilai !== null ? number_format($sesi->nilai, 2) : '-' }}
                        </div>
                        <div class="text-sm text-gray-500">Skor {{ $sesi->skor ?? '-' }} / {{ $sesi->skor_maks ?? '-' }}</div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="font-semibold text-gray-800 mb-3">Ringkasan pengerjaan</h4>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                    <div class="rounded-lg bg-green-50 p-3">
                        <div class="text-2xl font-bold text-green-700">{{ $ringkasan['benar'] }}</div>
                        <div class="text-xs text-green-800">Benar</div>
                    </div>
                    <div class="rounded-lg bg-red-50 p-3">
                        <div class="text-2xl font-bold text-red-700">{{ $ringkasan['salah'] }}</div>
                        <div class="text-xs text-red-800">Salah</div>
                    </div>
                    <div class="rounded-lg bg-gray-100 p-3">
                        <div class="text-2xl font-bold text-gray-700">{{ $ringkasan['tidak_dijawab'] }}</div>
                        <div class="text-xs text-gray-600">Tidak dijawab</div>
                    </div>
                    <div class="rounded-lg bg-yellow-50 p-3">
                        <div class="text-2xl font-bold text-yellow-700">{{ $ringkasan['ragu'] }}</div>
                        <div class="text-xs text-yellow-800">Ragu-ragu</div>
                    </div>
                </div>

                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                    <div class="flex justify-between border-b py-1">
                        <dt class="text-gray-500">Soal terjawab</dt>
                        <dd class="font-semibold text-gray-800">{{ $ringkasan['dijawab'] }} / {{ $ringkasan['total'] }}</dd>
                    </div>
                    <div class="flex justify-between border-b py-1">
                        <dt class="text-gray-500">Rata-rata jarak antar jawaban</dt>
                        <dd class="font-semibold text-gray-800">{{ $fmt($ringkasan['rata_selisih']) }}</dd>
                    </div>
                    <div class="flex justify-between border-b py-1">
                        <dt class="text-gray-500">Jarak terpanjang</dt>
                        <dd class="font-semibold text-gray-800">
                            {{ $fmt($ringkasan['maks_selisih']) }}
                            @if ($ringkasan['nomor_terlama']) <span class="text-gray-500 font-normal">(No. {{ $ringkasan['nomor_terlama'] }})</span> @endif
                        </dd>
                    </div>
                    <div class="flex justify-between border-b py-1">
                        <dt class="text-gray-500">Jarak terpendek</dt>
                        <dd class="font-semibold text-gray-800">
                            {{ $fmt($ringkasan['min_selisih']) }}
                            @if ($ringkasan['nomor_tercepat']) <span class="text-gray-500 font-normal">(No. {{ $ringkasan['nomor_tercepat'] }})</span> @endif
                        </dd>
                    </div>
                    <div class="flex justify-between border-b py-1">
                        <dt class="text-gray-500">Jawaban terakhir sampai selesai</dt>
                        <dd class="font-semibold text-gray-800">{{ $fmt($ringkasan['sisa_akhir']) }}</dd>
                    </div>
                    <div class="flex justify-between border-b py-1">
                        <dt class="text-gray-500">Pelanggaran dihitung</dt>
                        <dd class="font-semibold text-gray-800">{{ $log->where('dihitung', true)->count() }}</dd>
                    </div>
                </dl>

                <p class="mt-3 text-xs text-gray-400">
                    Jarak waktu dihitung dari waktu terakhir jawaban diubah. Angka besar belum tentu berarti siswa berpikir lama;
                    bisa juga siswa idle atau membuka soal lain. Gunakan sebagai indikasi, bukan bukti.
                </p>
            </div>

            {{-- Peta soal --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.75rem;">
                    <h4 class="font-semibold text-gray-800">Peta soal</h4>
                    <div id="filter-soal" style="display:flex;flex-wrap:wrap;gap:.25rem;font-size:.75rem;">
                        <button type="button" data-filter="semua" class="filter-btn" style="padding:.25rem .75rem;border-radius:9999px;border:0;cursor:pointer;">Semua</button>
                        <button type="button" data-filter="benar" class="filter-btn" style="padding:.25rem .75rem;border-radius:9999px;border:0;cursor:pointer;">Benar</button>
                        <button type="button" data-filter="salah" class="filter-btn" style="padding:.25rem .75rem;border-radius:9999px;border:0;cursor:pointer;">Salah</button>
                        <button type="button" data-filter="tidak" class="filter-btn" style="padding:.25rem .75rem;border-radius:9999px;border:0;cursor:pointer;">Tidak dijawab</button>
                        <button type="button" data-filter="ragu" class="filter-btn" style="padding:.25rem .75rem;border-radius:9999px;border:0;cursor:pointer;">Ragu-ragu</button>
                    </div>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:.375rem;">
                    @foreach ($baris as $b)
                        @php
                            $warna = ! $b['dijawab']
                                ? 'background:#d1d5db;color:#374151;'
                                : ($b['benar'] ? 'background:#22c55e;color:#fff;' : 'background:#ef4444;color:#fff;');
                            $cincin = $b['ragu'] ? 'box-shadow:0 0 0 2px #facc15;' : '';
                        @endphp
                        <a href="#soal-{{ $loop->iteration }}"
                           data-target="soal-{{ $loop->iteration }}"
                           class="kotak-soal"
                           title="No. {{ $loop->iteration }}{{ $b['ragu'] ? ' (ragu-ragu)' : '' }}"
                           style="width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;border-radius:.25rem;font-size:.75rem;font-weight:600;text-decoration:none;{{ $warna }}{{ $cincin }}">
                            {{ $loop->iteration }}
                        </a>
                    @endforeach
                </div>

                <div style="margin-top:.75rem;display:flex;flex-wrap:wrap;gap:1rem;font-size:.75rem;color:#6b7280;">
                    <span><span style="display:inline-block;width:.75rem;height:.75rem;border-radius:.125rem;background:#22c55e;vertical-align:middle;"></span> Benar</span>
                    <span><span style="display:inline-block;width:.75rem;height:.75rem;border-radius:.125rem;background:#ef4444;vertical-align:middle;"></span> Salah</span>
                    <span><span style="display:inline-block;width:.75rem;height:.75rem;border-radius:.125rem;background:#d1d5db;vertical-align:middle;"></span> Tidak dijawab</span>
                    <span><span style="display:inline-block;width:.75rem;height:.75rem;border-radius:.125rem;background:#fff;box-shadow:0 0 0 2px #facc15;vertical-align:middle;"></span> Ragu-ragu</span>
                </div>
            </div>

            {{-- Linimasa --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="font-semibold text-gray-800 mb-3">Linimasa pengerjaan</h4>

                <ol class="max-h-80 overflow-y-auto space-y-2 text-sm">
                    @foreach ($linimasa as $e)
                        @php
                            $titik = match ($e['tipe']) {
                                'mulai', 'selesai' => 'bg-violet-600',
                                'pelanggaran' => $e['dihitung'] ? 'bg-red-500' : 'bg-gray-400',
                                default => 'bg-indigo-400',
                            };
                        @endphp
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0 {{ $titik }}"></span>
                            <span class="w-20 shrink-0 text-gray-500 whitespace-nowrap">{{ $e['waktu']->format('H:i:s') }}</span>
                            <span class="{{ $e['tipe'] === 'pelanggaran' ? ($e['dihitung'] ? 'text-red-700' : 'text-gray-500') : 'text-gray-800' }}">
                                {{ $e['teks'] }}
                                @if ($e['tipe'] === 'pelanggaran' && ! $e['dihitung'])
                                    <span class="text-xs">(hanya dicatat)</span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Catatan pelanggaran --}}
            @if ($log->isNotEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                    <h4 class="font-semibold text-gray-800 mb-3">
                        Catatan pelanggaran ({{ $log->where('dihitung', true)->count() }} dihitung
                        @if ($ujian->batas_pelanggaran > 0) dari batas {{ $ujian->batas_pelanggaran }} @endif)
                    </h4>
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b bg-gray-100 text-gray-700">
                                <th class="py-2 px-3">Waktu</th>
                                <th class="py-2 px-3">Jenis</th>
                                <th class="py-2 px-3">Keterangan</th>
                                <th class="py-2 px-3">Dihitung</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($log as $l)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-3 whitespace-nowrap">{{ $l->created_at->format('H:i:s') }}</td>
                                    <td class="py-2 px-3">{{ $labelLog[$l->jenis] ?? $l->jenis }}</td>
                                    <td class="py-2 px-3">{{ $l->keterangan ?? '-' }}</td>
                                    <td class="py-2 px-3">
                                        @if ($l->dihitung)
                                            <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700">Ya</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-gray-200 text-gray-600 whitespace-nowrap">Hanya dicatat</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Kartu per soal --}}
            @foreach ($baris as $b)
                @php
                    $s = $b['soal'];
                    $status = ! $b['dijawab'] ? 'tidak' : ($b['benar'] ? 'benar' : 'salah');
                    $garis = ! $b['dijawab'] ? 'border-gray-300' : ($b['benar'] ? 'border-green-500' : 'border-red-500');
                    $lebar = $b['selisih'] !== null ? max(2, round($b['selisih'] / $maksSelisih * 100)) : 0;
                @endphp

                <div id="soal-{{ $loop->iteration }}"
                     data-status="{{ $status }}"
                     data-ragu="{{ $b['ragu'] ? '1' : '0' }}"
                     style="scroll-margin-top:1rem;"
                     class="kartu-soal bg-white shadow-sm sm:rounded-lg p-6 border-l-4 {{ $garis }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold">No. {{ $loop->iteration }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">{{ $tipeLabel[$s->tipe] }}</span>

                            @if (! $b['dijawab'])
                                <span class="px-2 py-0.5 rounded-full bg-gray-200 text-gray-600 whitespace-nowrap">Tidak dijawab</span>
                            @elseif ($b['benar'])
                                <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700">Benar</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700">Salah</span>
                            @endif

                            @if ($b['ragu'])
                                <span class="px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 whitespace-nowrap">Ditandai ragu-ragu</span>
                            @endif
                        </div>
                        <span class="font-semibold whitespace-nowrap">{{ $b['poin'] }} / {{ $s->poin }} poin</span>
                    </div>

                    {{-- Waktu pengerjaan soal ini --}}
                    @if ($b['selisih'] !== null)
                        <div class="mt-3">
                            <div class="flex flex-wrap items-center justify-between gap-x-4 text-xs text-gray-500">
                                <span>
                                    ⏱ <span class="font-semibold text-indigo-700">{{ $fmt($b['selisih']) }}</span>
                                    dari jawaban sebelumnya
                                </span>
                                <span>
                                    Dikerjakan ke-{{ $b['urut_kerja'] }} &middot; jam {{ $b['waktu']->format('H:i:s') }}
                                </span>
                            </div>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-gray-100">
                                <div class="h-1.5 rounded-full bg-indigo-400" style="width: {{ $lebar }}%"></div>
                            </div>
                        </div>
                    @endif

                    @if ($s->stimulus)
                        <div class="mt-3 p-3 bg-gray-50 rounded text-gray-700 text-sm whitespace-pre-line">{{ $s->stimulus }}</div>
                    @endif

                    @if ($s->gambar_url)
                        <img src="{{ $s->gambar_url }}" alt="Gambar soal" class="mt-3 max-h-60 rounded border">
                    @endif

                    <p class="mt-3 font-medium text-gray-900 whitespace-pre-line">{{ $s->pertanyaan }}</p>

                    <dl class="mt-3 text-sm space-y-1">
                        <div>
                            <dt class="inline text-gray-500">Jawaban siswa:</dt>
                            <dd class="inline font-semibold {{ ! $b['dijawab'] ? 'text-gray-500' : ($b['benar'] ? 'text-green-700' : 'text-red-700') }}">
                                {{ $b['jawaban'] }}
                            </dd>
                        </div>
                        <div>
                            <dt class="inline text-gray-500">Kunci:</dt>
                            <dd class="inline font-semibold text-green-700">{{ $b['kunci'] }}</dd>
                        </div>
                    </dl>
                </div>
            @endforeach

            <a href="{{ route('guru.hasil.index', $ujian) }}" class="inline-block text-gray-100 rounded-sm bg-violet-700 p-2 py-3">&larr; Kembali ke hasil ujian</a>
        </div>
    </div>
    {{-- Filter & navigasi peta soal (JavaScript biasa, tanpa Alpine) --}}
    <script>
        (function () {
            var kartu = document.querySelectorAll('.kartu-soal');
            var tombol = document.querySelectorAll('.filter-btn');
            var aktif = 'semua';

            function terapkan(f) {
                aktif = f;

                kartu.forEach(function (k) {
                    var cocok = f === 'semua'
                        || k.dataset.status === f
                        || (f === 'ragu' && k.dataset.ragu === '1');
                    k.style.display = cocok ? '' : 'none';
                });

                tombol.forEach(function (t) {
                    var on = t.dataset.filter === f;
                    t.style.background = on ? '#6d28d9' : '#f3f4f6';
                    t.style.color = on ? '#ffffff' : '#374151';
                });
            }

            tombol.forEach(function (t) {
                t.addEventListener('click', function () { terapkan(t.dataset.filter); });
            });

            // Klik kotak nomor: tampilkan semua soal dulu supaya target pasti terlihat, lalu gulir
            document.querySelectorAll('.kotak-soal').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (aktif !== 'semua') { terapkan('semua'); }
                    var target = document.getElementById(a.dataset.target);
                    if (target) { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
                });
            });

            terapkan('semua');
        })();
    </script>
</x-app-layout>