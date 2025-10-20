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
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('guru.index') }}">Data Guru</a></li>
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
                    <li class="mb-2 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                            href="{{ route('jadmapel.index') }}">Data Jadwal Pelajaran</a></li>
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="w-4/5 p-3">
            <div class="flex justify-between items-center text-white p-4 rounded" style="background-color: #25BF46;">
                <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                    <span class="font-semibold block text-sm text-black-700">Form Data Jadwal Pelajaran</span>
                </h1>
                <span class="font-semibold text-black">Admin</span>
            </div>
            <div class="p-3 shadow rounded mt-3" style="background: #B8FCA7;">
                <form action="{{ route('jadmapel.store') }}" method="POST">
                    @if ($errors->any())
                        <div id="flash-message" class="bg-red-500 text-white p-3 rounded">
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
                            }, 3000); // Pesan menghilang dalam 3 detik
                        </script>
                    @endif
                    @csrf
                    <div class="mb-2">
                        <label class="block font-semibold">
                            Hari <span class="text-red-500">*</span>
                        </label>
                        <select name="hari" class="w-full p-2 border rounded" required>
                            <option value=""></option>
                            <option value="Senin" {{ old('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                            <option value="Selasa" {{ old('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="Rabu" {{ old('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="Kamis" {{ old('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="Jumat" {{ old('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="Sabtu" {{ old('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold">
                            Jam Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="time" name="jam_mulai" step="60" class="w-full p-2 border rounded" 
                            value="{{ $jadmapel->jam_mulai ?? old('jam_mulai') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold">
                            Jam Selesai <span class="text-red-500">*</span>
                        </label>
                        <input type="time" name="jam_selesai" step="60" class="w-full p-2 border rounded" 
                            value="{{ $jadmapel->jam_selesai ?? old('jam_selesai') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="block font-semibold">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <select name="kelas_id" class="w-full p-2 border rounded" required>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="block font-semibold">
                            Guru <span class="text-red-500">*</span>
                        </label>
                        <select name="guru_id" class="w-full p-2 border rounded" required>
                            @foreach ($gurus as $guru)
                                <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="block font-semibold">
                            Mapel <span class="text-red-500">*</span>
                        </label>
                        <select name="mapel_id" class="w-full p-2 border rounded" required>
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}" {{ old('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="block font-semibold">
                            Tahun Ajaran <span class="text-red-500">*</span>
                        </label>
                        <select name="tahun_ajaran_id" class="w-full p-2 border rounded" required>
                            <option value="">-- Pilih Tahun Ajaran --</option>
                            @foreach ($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>
                                {{ $ta->tahun }} - {{ $ta->semester }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-1 rounded">Tambah</button>
                    <a href="{{ route('jadmapel.index') }}" class="bg-gray-500 text-white px-4 py-1 rounded">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>