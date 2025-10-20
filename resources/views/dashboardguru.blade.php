<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex min-h-screen bg-gradient-to-b from-[#38C315] to-[#91DE7E] font-sans">
    <aside class="w-1/5 bg-gradient-to-b from-[#25BF46] via-[#1A8A33] to-[#115921] text-white p-5">
        <div class="text-center mb-10">
            <img src="{{ asset('images/logo_alhasaniyah-removebg-preview.png') }}" class="w-32 mx-auto" alt="Logo">
        </div>
        <nav class="rounded-lg p-2 bg-gradient-to-b from-[#25BF46] to-[#1A8A33]">
            <ul>
                @if (Auth::user()->role == 'akademik')
                    <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('guru.index') }}">Data Guru</a></li>
                @endif
                @if (Auth::guard('guru')->user())
                    <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('guru.profil') }}">Profil Guru</a></li>
                @endif
                @if (Auth::user()->role == 'akademik')
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('siswa.index') }}">Data Siswa</a></li>
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('kelas.index') }}">Data Kelas</a></li>
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('mapel.index') }}">Mata Pelajaran</a></li>
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
                @endif
                @if (Auth::user()->role == 'kepala_sekolah')
                    <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
                @endif
                <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
            </ul>
        </nav>
    </aside>
    <main class="flex-1 p-6">
        <header class="flex justify-between items-center bg-[#25BF46] p-4 rounded-lg">
            <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                <span class="font-semibold block text-sm text-black-700">Dashboard</span>
            </h1>
            @if (Auth::guard('guru')->user())
                <div class="font-semibold text-black">Guru</div>
            @endif
        </header>
        <div class="p-6 shadow rounded mt-5 bg-[#B8FCA7]">
            <h4 class="text-center text-xl font-semibold mb-4">Jadwal Mengajar Anda</h4>
            <div class="flex justify-end mb-2">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <!-- Tahun Ajaran -->
                    <select name="tahun_ajaran_id" class="p-2 border rounded" onchange="this.form.submit()">
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @foreach ($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ $tahunAjaranId == $ta->id ? 'selected' : '' }}>
                                {{ $ta->tahun }} - {{ $ta->semester }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Kelas -->
                    <select name="kelas_id" class="p-2 border rounded" {{ $tahunAjaranId ? '' : 'disabled' }}>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasList as $kls)
                            <option value="{{ $kls->id }}" {{ $kelasId == $kls->id ? 'selected' : '' }}>
                                {{ $kls->nama }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Cari</button>
                </form>

            </div>
            @if ($jadwal->isEmpty())
                <div class="text-center text-red-600 rounded mt-4">
                    @if (!$tahunAjaranId && !$kelasId && $totalJadwalGuru == 0)
                        Anda belum memiliki jadwal mengajar.
                    @elseif ($tahunAjaranId && !$kelasId)
                        Silakan pilih kelas terlebih dahulu.
                    @elseif ($tahunAjaranId && $kelasId)
                        Jadwal mengajar anda pada tahun ajaran dan kelas ini tidak tersedia.
                    @endif
                </div>
            @else
                <table class="table-auto w-full border-collapse border border-gray-300 mt-4">
                    <thead>
                        <tr class="bg-green-700 text-white text-center">
                            <th class="border border-gray-300 p-3">Hari</th>
                            <th class="border border-gray-300 p-3">Jam</th>
                            <th class="border border-gray-300 p-3">Kelas</th>
                            <th class="border border-gray-300 p-3">Mata Pelajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwal as $item)
                            <tr class="text-center">
                                <td class="border border-gray-300 p-3">{{ $item->hari }}</td>
                                <td class="border border-gray-300 p-3">{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</td>
                                <td class="border border-gray-300 p-3">
                                    <a href="{{ route('guru.siswa', ['id' => $item->kelas->id]) }}"
                                        class="text-black-600 hover:underline">
                                        {{ $item->kelas->nama }}
                                    </a>
                                </td>
                                <td class="border border-gray-300 p-3">{{ $item->mapel->nama }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            @if ($jadwal->count() > 0)
                <div class="flex gap-4 mb-4 mt-4">
                    <a href="{{ route('dashboardguru.export.pdf') }}"
                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">Export PDF</a>
                    <a href="{{ route('dashboardguru.export.word') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Export Word</a>
                </div>
            @endif
        </div>
    </main>
</body>

</html>