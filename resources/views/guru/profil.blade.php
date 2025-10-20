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
                    <li class="mb-4 rounded-lg p-2 bg-[#117A2A] cursor-pointer"><a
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
                    <h2 class="text-2xl font-semibold mb-5">Profil Guru</h2>
            
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Nama --}}
                        <div>
                            <label class="block text-gray-700">Nama</label>
                            <p class="mt-1">{{ $guru->nama }}</p>
                        </div>
            
                        {{-- Pendidikan --}}
                        <div>
                            <label class="block text-gray-700">Pendidikan</label>
                            <p class="mt-1">{{ $guru->pendidikan }}</p>
                        </div>
            
                        {{-- Jenis Kelamin --}}
                        <div>
                            <label class="block text-gray-700">Jenis Kelamin</label>
                            <p class="mt-1">{{ $guru->jenis_kelamin }}</p>
                        </div>
            
                        {{-- Nomor Telepon --}}
                        <div>
                            <label class="block text-gray-700">Nomor Telepon</label>
                            <p class="mt-1">{{ $guru->no_tlp }}</p>
                        </div>

                        {{-- Alamat --}}
                        <div class="md:col-span-2">
                            <label class="block text-gray-700">Alamat</label>
                            <p class="mt-1">{{ $guru->alamat }}</p>
                        </div>
                        
                        {{-- Email --}}
                        <div>
                            <label class="block text-gray-700">Email</label>
                            <p class="mt-1">{{ $guru->email }}</p>
                        </div>
            
                        {{-- Password --}}
                        <div class="md:col-span-2">
                            <label class="block text-gray-700">Password</label>
                            <p class="mt-1">{{ $guru->password_plain }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('guru.edit', $guru->id) }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Edit Profil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>