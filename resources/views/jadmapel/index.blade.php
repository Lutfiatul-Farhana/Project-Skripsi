<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jadwal Mata Pelajaran - Sistem Informasi Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(to right, #79E05F, #38C315);
        }

        .sidebar-gradient {
            background: linear-gradient(to bottom, #25BF46, #1A8A33, #115921);
        }

        .menu-gradient {
            background: linear-gradient(to right, #25BF46, #1A8A33);
        }
    </style>
</head>

<body class="gradient-bg h-screen">
    <div class="flex h-full">
        <!-- Sidebar -->
        <div class="w-1/5 sidebar-gradient p-5 text-white">
            <div class="mb-6 flex justify-center">
                <img src="{{ asset('images/logo_alhasaniyah-removebg-preview.png') }}" alt="Logo"
                    class="h-32 w-auto mb-2">
            </div>
            <nav class="rounded-lg p-2 bg-gradient-to-b from-[#25BF46] to-[#1A8A33]">
                <ul>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('dashboard') }}">Dashboard</a></li>
                    @if (Auth::user()->role == 'akademik')
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('guru.index') }}">Data Guru</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('tahunajaran.index') }}">Data Tahun Ajaran</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('kelas.index') }}">Data Kelas</a></li>
                        <li class="mb- rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href={{ route('siswa.index') }}>Data Siswa</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('jurusan.index') }}">Data Jurusan</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('mapel.index') }}">Mata
                                Pelajaran</a></li>
                        <li class="mb-2 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                    @endif
                    @if (Auth::user()->role == 'kepala_sekolah')
                        <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
                        <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                    @endif
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="w-4/5 p-3">
            <div class="flex justify-between items-center text-white p-4 rounded" style="background-color: #25BF46;">
                <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                    <span class="font-semibold block text-sm text-black-700">Data Jadwal Pelajaran</span>
                </h1>
                @if (Auth::user()->role == 'akademik')
                    <div class="font-semibold text-black">Admin</div>
                @endif
                @if (Auth::user()->role == 'guru')
                    <div class="font-semibold text-black">Guru</div>
                @endif
                @if (Auth::user()->role == 'kepala_sekolah')
                    <div class="font-semibold text-black">Kepala Sekolah</div>
                @endif
            </div>
            <div class="p-6 shadow rounded mt-3" style="background: #B8FCA7;">
                <div class="flex justify-end mb-2">
                    <form method="GET" action="{{ route('jadmapel.index') }}" class="flex items-center space-x-2">
                       <!-- Dropdown Tahun Ajaran -->
                        <select name="tahun_ajaran_id" class="p-2 border rounded" onchange="this.form.submit()">
                            <option value="">-- Pilih Tahun Ajaran --</option>
                            @foreach ($tahunAjarans as $ta)
                                <option value="{{ $ta->id }}" {{ request('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>
                                    {{ $ta->tahun }} - {{ $ta->semester }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Dropdown Kelas -->
                        <select name="kelas_id" class="p-2 border rounded" {{ request('tahun_ajaran_id') ? '' : 'disabled' }}>
                            @if (request('tahun_ajaran_id'))
                                <option value="">-- Semua Kelas --</option>
                                @foreach ($kelasList as $k)
                                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach
                            @else
                                <option value="">-- Kelas --</option>
                            @endif
                        </select>
                        <!-- Tombol Cari -->
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Cari</button>
                    </form>
                </div>

                @if (session('success'))
                    <div id="flash-message" class="bg-green-500 text-white p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                    <script>
                        setTimeout(function () {
                            document.getElementById('flash-message').style.display = 'none';
                        }, 2000);
                    </script>
                @endif

                @php
                    $isAkademik = Auth::user()->role == 'akademik';
                    $isKepsek = Auth::user()->role == 'kepala_sekolah';
                @endphp

                @if(Auth::user()->role == 'akademik' || Auth::user()->role == 'kepala_sekolah' || $kelasId)
                
                @if ($jadmapels && $jadmapels->count() > 0)
                    <h4 class="text-center text-xl font-semibold mb-4">Daftar Jadwal Pelajaran</h4>
                    <table class="table-auto w-full border-collapse border border-gray-300 mt-4">
                        <thead>
                            <tr class="bg-green-700 text-white text-center">
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">No</th>
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">Hari</th>
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">Jam</th>
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">Kelas</th>
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">Guru</th>
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">Mapel</th>
                                @if (Auth::user()->role == 'akademik')
                                    <th class="border border-gray-300 p-3 break-words whitespace-normal">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadmapels as $jadmapel)
                                <tr>
                                    <td class="border border-gray-300 p-2 text-center">
                                        {{ $loop->iteration + $jadmapels->firstItem() - 1 }}
                                    </td>                                    <td class="border border-gray-300 p-2 text-center">{{ $jadmapel->hari }}</td>
                                    <td class="border border-gray-300 p-2 text-center">{{ $jadmapel->jam_mulai }} - {{ $jadmapel->jam_selesai }}</td>
                                    <td class="border border-gray-300 p-2 text-center">{{ $jadmapel->kelas->nama }}</td>
                                    <td class="border border-gray-300 p-2 text-center">{{ $jadmapel->guru->nama }}</td>
                                    <td class="border border-gray-300 p-2 text-center">{{ $jadmapel->mapel->nama }}</td>
                                    @if (Auth::user()->role == 'akademik')
                                        <td class="border border-gray-300 p-2 text-center">
                                            <div class="flex justify-center space-x-2">
                                                <a href="{{ route('jadmapel.edit', $jadmapel->id) }}"
                                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                                                    Edit
                                                </a>
                                                <form action="{{ route('jadmapel.destroy', $jadmapel->id) }}" method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (Auth::user()->role == 'kepala_sekolah')
                    <div class="mt-4 flex space-x-2">
                        <a href="{{ route('jadmapel.export.pdf', ['kelas_id' => request('kelas_id'), 'tahun_ajaran_id' => request('tahun_ajaran_id')]) }}"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Export PDF</a>
                        <a href="{{ route('jadmapel.export.word', ['kelas_id' => request('kelas_id'), 'tahun_ajaran_id' => request('tahun_ajaran_id')]) }}"
                            class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded">Export Word</a>
                    </div>
                    @endif
                    <div class="mt-4">
                        {{ $jadmapels->links() }}
                    </div>
                    @if (Auth::user()->role == 'akademik')
                        <div class="mt-4 flex space-x-2">
                            <a href="{{ route('jadmapel.export.pdf', ['kelas_id' => request('kelas_id'), 'tahun_ajaran_id' => request('tahun_ajaran_id')]) }}"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded">Export PDF</a>
                            <a href="{{ route('jadmapel.export.word', ['kelas_id' => request('kelas_id'), 'tahun_ajaran_id' => request('tahun_ajaran_id')]) }}"
                                class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-1 rounded">Export Word</a>
                        </div>
                    @endif
                    @else
                    {{-- Pesan berdasarkan kondisi --}}
                    @if ($isKepsek && !$tahunAjaranId)
                        <p class="text-center text-gray-500">Silakan pilih Tahun Ajaran terlebih dahulu.</p>
                    @elseif (($isKepsek || $isAkademik) && $tahunAjaranId && !$kelasId)
                        <p class="text-center text-gray-500">Silakan pilih Kelas.</p>
                    @elseif (($isKepsek || $isAkademik) && $tahunAjaranId && $kelasId)
                        <p class="text-center text-red-500">Jadwal Pelajaran pada tahun ajaran dan kelas ini tidak tersedia.</p>
                    @endif
                @endif
            @else
            @endif
            @if (Auth::user()->role == 'akademik')
                <div class="mt-4">
                    <a href="{{ route('jadmapel.create') }}"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tambah Data</a>
                </div>
                @endif            
            </div>
        </div>
    </div>
</body>

</html>