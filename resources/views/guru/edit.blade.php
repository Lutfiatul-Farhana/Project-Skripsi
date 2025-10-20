<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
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
                    @if (Auth::guard('guru')->user())
                        <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('guru.profil') }}">Profil Guru</a></li>
                    @endif
                    @if (Auth::user()->role == 'akademik')
                        <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                                href="{{ route('dashboard') }}">Dashboard</a></li>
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
                    @endif
                    <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="w-4/5 p-2">
            <div class="flex justify-between items-center text-white p-2 rounded" style="background-color: #25BF46;">
                <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                    <span class="font-semibold block text-sm text-black-700">Form Data Guru</span>
                </h1>
                @if (Auth::user()->role == 'akademik')
                <span class="font-semibold text-black">Admin</span>
                @endif

                @if (Auth::guard('guru')->user())
                <span class="font-semibold text-black">Guru</span>
                @endif
            </div>
            <div class="p-3 shadow rounded mt-3" style="background: #B8FCA7;">
                <form action="{{ route('guru.update', $guru->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="mb-1">
                        <label class="block font-semibold">
                            Nama <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama" class="w-full p-2 border rounded" value="{{$guru->nama}}"
                            required>
                    </div>
                    <div class="mb-1">
                        <label class="block font-semibold">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select name="jenis_kelamin" class="w-full p-2 border rounded" required>
                            <option value="Laki-laki" {{ $guru->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="Perempuan" {{ $guru->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-1">
                        <label class="block font-semibold">
                            Pendidikan <span class="text-red-500">*</span>
                        </label>
                        <select name="pendidikan" class="w-full p-2 border rounded" required>
                            <option value="S1" {{ $guru->pendidikan == 'S1' ? 'selected' : '' }}>S1</option>
                            <option value="S2" {{ $guru->pendidikan == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ $guru->pendidikan == 'S3' ? 'selected' : '' }}>S3</option>
                        </select>
                    </div>
                    <div class="mb-1">
                        <label class="block font-semibold">
                            Alamat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="alamat" class="w-full p-2 border rounded" value="{{ $guru->alamat }}"
                            required>
                    </div>
                    <div class="mb-1 relative">
                        <label class="block font-semibold">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email"
                            class="w-full p-2 border rounded @error('email') border-red-500 @enderror"
                            pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.com$" title="Email harus sesuai format"
                            value="{{ old('email', $guru->email ?? '') }}" required autocomplete="off">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-1">
                        <label class="block font-semibold">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" class="w-full p-2 border rounded"
                                title="Password minimal 6"
                                value="{{ old('password_plain', $guru->password_plain ?? '') }}" required>
                            <button type="button" id="togglePassword"
                                class="absolute right-2 top-1/2 transform -translate-y-1/2">
                                <i id="eyeIcon" class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="block font-semibold">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="w-full p-2 border rounded  @error('password') border-red-500 @enderror">
                            <button type="button" id="toggleConfirmPassword"
                                class="absolute right-2 top-1/2 transform -translate-y-1/2">
                                <i id="confirmEyeIcon" class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                        </p>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="block font-semibold">
                            No Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="no_tlp" class="w-full p-2 border rounded" pattern="\d{10,13}"
                            title="Nomor telepon harus 10-13 digit angka" value="{{ $guru->no_tlp }}" required>
                    </div>
                    @if (Auth::user()->role == 'akademik')
                        <button type="submit" class="bg-green-600 text-white px-4 py-1 rounded">Update</button>
                        <a href="{{ route('guru.index') }}" class="bg-gray-500 text-white px-4 py-1 rounded">Batal</a>
                    @endif
                    @if (Auth::guard('guru')->user())
                        <button type="submit {{ route('guru.profil') }}"
                            class="bg-green-600 text-white px-4 py-1 rounded">Update</button>
                        <a href="{{ route('guru.profil') }}" class="bg-gray-500 text-white px-4 py-1 rounded">Batal</a>
                    @endif
                </form>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                
                        // Toggle visibility password
                        const togglePassword = document.getElementById('togglePassword');
                        const eyeIcon = document.getElementById('eyeIcon');
                        const password = document.getElementById('password');
                
                        togglePassword?.addEventListener('click', () => {
                            const isHidden = password.type === 'password';
                            password.type = isHidden ? 'text' : 'password';
                            eyeIcon.className = isHidden ? 'fas fa-eye' : 'fas fa-eye-slash';
                        });
                
                        // Toggle visibility konfirmasi password
                        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
                        const confirmEyeIcon = document.getElementById('confirmEyeIcon');
                        const confirmPassword = document.getElementById('password_confirmation');
                
                        toggleConfirmPassword?.addEventListener('click', () => {
                            const isHidden = confirmPassword.type === 'password';
                            confirmPassword.type = isHidden ? 'text' : 'password';
                            confirmEyeIcon.className = isHidden ? 'fas fa-eye' : 'fas fa-eye-slash';
                        });
                    });
                </script>                
            </div>
        </div>
    </div>
</body>

</html>