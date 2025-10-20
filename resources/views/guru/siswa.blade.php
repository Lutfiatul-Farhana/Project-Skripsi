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
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a
                        href="{{ route('guru.profil') }}">Profil Guru</a></li>
                    <li class="mb-4 rounded-lg p-2 hover:bg-[#117A2A] cursor-pointer"><a href="/logout">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="w-4/5 p-6">
            <div class="flex justify-between items-center text-white p-4 rounded" style="background-color: #25BF46;">
                <h1 class="text-2xl font-bold text-black">Sistem Informasi Akademik
                    <span class="font-semibold block text-sm text-black-700">Data Guru</span>
                </h1>
            <div class="font-semibold text-black">Guru</div>
            </div>
            <div class="container mx-auto p-6">
                <div class="p-6 shadow rounded mt-5" style="background: #B8FCA7;">
                    <h2 class="text-2xl font-semibold mb-4">Daftar Siswa Kelas {{ $nama }}</h2>
                    <table class="table-auto w-full border border-gray-300 p-3 break-words whitespace-normal">
                        <thead class="bg-green-700">
                            <tr  class="text-white text-center">
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">No</th>
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">NIS</th>
                                <th class="border border-gray-300 p-3 break-words whitespace-normal">Nama Siswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswa as $index => $s)
                            <tr class="text-center">
                                <td class="border p-2">{{ $index + 1 }}</td>
                                <td class="border p-2">{{ $s->nis }}</td>
                                <td class="border p-2">{{ $s->nama }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="border p-2 text-center">Tidak ada siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('dashboard') }}" class="inline-block mt-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Kembali
                    </a>
                </div>                
        </div>
    </div>
</body>

</html>