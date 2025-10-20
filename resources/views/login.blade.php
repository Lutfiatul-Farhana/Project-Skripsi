<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <title>Login - Madrasah Aliyah Al Hasaniyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="flex flex-col items-center justify-center min-h-screen bg-gradient-to-b from-[#38C315] to-[#91DE7E] font-sans">
    <div class="w-full bg-[#149F32] text-black text-center py-4 font-bold text-3xl absolute top-0 left-0">Madrasah
        Aliyah Al Hasaniyah</div>

    <img src="{{ asset('images/logo_alhasaniyah-removebg-preview.png') }}" class="w-40 mx-auto" alt="Logo">
    <h3 class="text-xl font-semibold text-black-700 mt-2">Login</h3>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $item)
            <li>{{$item}}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="" method="POST" class="mt-4">
        @csrf
        <div class="mb-4 text-left">
            <div class="flex items-center bg-white border rounded-lg px-3 py-1">
                <input type="text" name="email" placeholder="Email" class="w-full border-none outline-none text-lg" required>
            </div>
        </div>
        <div class="mb-4 text-left">
            <div class="flex items-center bg-white border rounded-lg px-3 py-1">
                <input type="password" name="password" id="password" placeholder="Password" class="w-full border-none outline-none text-lg" required>
                <button type="button" onclick="togglePassword()" class="ml-2 text-gray-600 focus:outline-none">
                    <i id="toggleIcon" class="fa fa-eye-slash"></i>
                </button>
            </div>
        </div>
        <button type="submit"
            class="w-full bg-[#5075D6] text-white py-1 rounded-lg font-semibold hover:bg-[#0056b3]">Login</button>
    </form>
    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            const icon = document.getElementById("toggleIcon");
    
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>

</html>