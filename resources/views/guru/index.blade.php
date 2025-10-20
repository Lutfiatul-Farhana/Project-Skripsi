<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Sistem Informasi Akademik</title>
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
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('dashboard') }}">Dashboard</a></li>
                    @if (Auth::guard('guru')->user())
                        <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('guru.profil') }}">Data Guru</a></li>
                        <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                    @endif
                    @if (Auth::user()->role == 'akademik')
                        <li class="mb-2 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a href="{{ route('guru.index') }}">Data
                                Guru</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('tahunajaran.index') }}">Data Tahun Ajaran</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('kelas.index') }}">Data Kelas</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('siswa.index') }}">Data Siswa</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('jurusan.index') }}">Data Jurusan</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('mapel.index') }}">Mata
                                Pelajaran</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                    @endif
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="w-4/5 p-6">
            <div class="flex justify-between items-center text-white p-4 rounded" style="background-color: #25BF46;">
                <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                    <span class="font-semibold block text-sm text-black-700">Data Guru</span>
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
            <div class="p-6 shadow rounded mt-5" style="background: #B8FCA7;">
                <h4 class="text-center text-xl font-semibold mb-4">Daftar Guru</h4>
                <table class="table-auto w-full border-collapse border border-gray-300 mt-4">
                    <thead>
                        <tr class="bg-green-700 text-white text-center">
                            @if (session('success'))
                                <div id="flash-message" class="bg-green-500 text-white p-3 rounded mb-4">
                                    {{ session('success') }}
                                </div>

                                <script>
                                    setTimeout(function () {
                                        document.getElementById('flash-message').style.display = 'none';
                                    }, 2000); // Pesan menghilang dalam 2 detik
                                </script>
                            @endif
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">No</th>
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">Nama</th>
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">Jenis Kelamin</th>
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">Pendidikan</th>
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">Alamat</th>
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">Email</th>
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">Password</th>
                            <th class="border border-gray-300 p-3 break-words whitespace-normal">No Telepon</th>
                            @if  (Auth::user()->role == 'akademik')
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($gurus as $guru)
                            <tr>
                                <td class="border border-gray-300 p-3">
                                    {{ $loop->iteration + ($gurus->currentPage() - 1) * $gurus->perPage() }}
                                </td>
                                <td class="border border-gray-300 p-3 break-words">{{ $guru->nama }}</td>
                                <td class="border border-gray-300 p-3">{{ $guru->jenis_kelamin }}</td>
                                <td class="border border-gray-300 p-3">{{ $guru->pendidikan }}</td>
                                <td class="border border-gray-300 p-3 break-words">{{ $guru->alamat }}</td>
                                <td class="border border-gray-300 p-3 break-all max-w-xs">{{ $guru->email }}</td>
                                <td class="border border-gray-300 p-3">{{ Str::repeat('*', strlen($guru->password_plain)) }}
                                </td>
                                <td class="border border-gray-300 p-3">{{ $guru->no_tlp }}</td>
                                <td>
                                    @if (Auth::user()->role == 'akademik')
                                        <div class="flex justify-center space-x-2">
                                            <a href="{{ route('guru.edit', $guru->id) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                                                Edit
                                            </a>

                                            <form action="{{ route('guru.destroy', $guru->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- Tombol navigasi halaman --}}
                <div class="mt-4">
                    {{ $gurus->links() }}
                </div>
                <div class="mt-4">
                    <a href="{{ route('guru.create') }}"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tambah Data</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>