<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Sistem Informasi Akademik</title>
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
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('guru.index') }}">Data Guru</a></li>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('tahunajaran.index') }}">Data Tahun Ajaran</a></li>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('kelas.index') }}">Data Kelas</a></li>
                    <li class="mb-2 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('siswa.index') }}">Data Siswa</a></li>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('jurusan.index') }}">Data Jurusan</a></li>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('mapel.index') }}">Mata
                            Pelajaran</a></li>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="w-4/5 p-6">
            <div class="flex justify-between items-center text-white p-4 rounded" style="background-color: #25BF46;">
                <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                    <span class="font-semibold block text-sm text-black-700">Form Data Siswa</span>
                </h1>
                <span class="font-semibold text-black">Admin</span>
            </div>
            <div class="p-6 shadow rounded mt-5" style="background: #B8FCA7;">
                <form action="{{ route(name: 'siswa.store') }}" method="POST">
                    @csrf
                    @if ($errors->any())
                        <div id="flash-message" class="bg-red-500 text-white p-3 rounded mb-3">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <script>
                            setTimeout(function () {
                                var flashMessage = document.getElementById('flash-message');
                                if (flashMessage) {
                                    flashMessage.style.display = 'none';
                                }
                            }, 2000); // Pesan menghilang dalam 2 detik
                        </script>
                    @endif
                    <div class="mb-3">
                        <label class="block font-semibold">
                            NIS <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nis" value="{{ old('nis') }}" class="w-full p-2 border rounded"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="block font-semibold">
                            Nama <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="w-full p-2 border rounded"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="block font-semibold">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select name="jenis_kelamin" class="w-full p-2 border rounded" required>
                            <option value=""></option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block font-semibold">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <select name="kelas_id" class="w-full p-2 border rounded" required>
                            <option value=""></option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block font-semibold">
                            Alamat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="alamat" value="{{ old('alamat') }}" class="w-full p-2 border rounded"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold">No Telepon</label>
                        <input type="text" name="no_tlp" class="w-full p-2 border rounded" pattern="\d{10,13}"
                            title="Nomor telepon harus 10-13 digit angka">
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Tambah</button>
                    <a href="{{ route('siswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>