<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - Sistem Informasi Akademik</title>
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
                    <li class="mb-2 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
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
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="w-4/5 p-6">
            <div class="flex justify-between items-center text-white p-4 rounded" style="background-color: #25BF46;">
                <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                    <span class="font-semibold block text-sm text-black-700">Form Tahun Ajaran</span>
                </h1>
                <span class="font-semibold text-black">Admin</span>
            </div>
            <div class="p-6 shadow rounded mt-5" style="background: #B8FCA7;">
                <form action="{{ route('tahunajaran.update', $tahun->id) }}" method="post">
                    @csrf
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
                            }, 2000); // Pesan menghilang dalam 2 detik
                        </script>
                    @endif
                    @method('PUT')
                    <div class="mb-3">
                        <label class="block font-semibold">
                            Tahun (Contoh: 2024/2025) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="tahun" class="w-full p-2 border rounded"
                            value="{{ old('tahun', $tahun->tahun) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold">
                            Semester <span class="text-red-500">*</span>
                        </label>
                        <select name="semester" class="w-full p-2 border rounded" required>
                            <option value=""></option>
                            <option value="Ganjil" {{ old('semester', $tahun->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ old('semester', $tahun->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
                    <a href="{{ route('tahunajaran.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                </form>

            </div>
        </div>
    </div>
</body>

</html>