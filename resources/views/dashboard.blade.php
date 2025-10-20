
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
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo_alhasaniyah-removebg-preview.png') }}" class="w-32 mx-auto" alt="Logo">
        </div>
        <nav class="rounded-lg p-2 bg-gradient-to-b from-[#25BF46] to-[#1A8A33]">
            <ul>
                <li class="mb-3 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                @if (Auth::user()->role == 'akademik')
                <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('guru.index') }}">Data Guru</a></li>
                <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('tahunajaran.index') }}">Data Tahun Ajaran</a></li>
                <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('kelas.index') }}">Data Kelas</a></li>
                <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('siswa.index') }}">Data Siswa</a></li>
                <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('jurusan.index') }}">Data Jurusan</a></li>
                <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('mapel.index') }}">Mata Pelajaran</a></li>
                <li class="mb-2 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
                @endif
                @if (Auth::guard('guru')->user())
                <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
                    href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                    href="{{ route('guru.profil') }}">Profil Guru</a></li>
                @endif
                @if (Auth::user()->role == 'kepala_sekolah')
                <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="{{ route('jadmapel.index') }}">Jadwal Pelajaran</a></li>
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
            @if (Auth::user()->role == 'akademik')
            <div class="font-semibold text-black">Admin</div>
            @endif
            @if (Auth::user()->role == 'kepala_sekolah')
            <div class="font-semibold text-black">Kepala Sekolah</div>
            @endif
        </header>
        <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-[#25BF46] text-white p-4 rounded-lg text-center">
                <p class="text-xl font-bold">{{ $jumlahGuru ?? 0 }}</p> <!-- Default 0 jika null -->
                <p>Data Guru</p>
            </div>
            <div class="bg-[#25BF46] text-white p-4 rounded-lg text-center">
                <p class="text-xl font-bold">{{ $jumlahKelas ?? 0 }}</p>
                <p>Data Kelas</p>
            </div>
            <div class="bg-[#25BF46] text-white p-4 rounded-lg text-center">
                <p class="text-xl font-bold">{{ $jumlahMapel ?? 0 }}</p>
                <p>Mata Pelajaran</p>
            </div>
            <div class="bg-[#25BF46] text-white p-4 rounded-lg text-center">
                <p class="text-xl font-bold">{{ $jumlahJadwal ?? 0 }}</p>
                <p>Jadwal Pelajaran</p>
            </div>
        </section>
    </main>
</body>
</html>