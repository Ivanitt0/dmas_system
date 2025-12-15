<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSU Registrar - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes rotate-3d {
            0% { transform: rotateY(0deg) rotateX(0deg); }
            25% { transform: rotateY(90deg) rotateX(10deg); }
            50% { transform: rotateY(180deg) rotateX(-10deg); }
            75% { transform: rotateY(270deg) rotateX(10deg); }
            100% { transform: rotateY(360deg) rotateX(0deg); }
        }
        .animate-rotate-3d { animation: rotate-3d 10s linear infinite; transform-style: preserve-3d; }
    </style>
</head>

<body class="flex items-center justify-center h-screen bg-gradient-to-br from-yellow-400 to-blue-900" x-data="{ musicMuted: true }">

    <audio id="background-music" autoplay loop :muted="musicMuted">
        <source src="{{ asset('audio/psu-hymn.mp3') }}" type="audio/mpeg">
    </audio>

    <button
        @click="musicMuted = !musicMuted; $nextTick(() => { document.getElementById('background-music').play().catch(e => console.error(e)); })"
        class="fixed top-4 right-4 p-3 rounded-full bg-yellow-500 text-white shadow-lg z-50 hover:bg-yellow-600 transition-colors"
        aria-label="Toggle background music">
        <template x-if="musicMuted">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25m-2.25 2.25L17.25 9.75M7.5 7.5h.008v.008H7.5V7.5Zm-1.875 0h.008v.008H5.625V7.5ZM5.625 10.5h.008v.008H5.625V10.5Zm4.875-3.75h.008v.008h-.008V6.75Zm4.125 0h.008v.008h-.008V6.75ZM15 7.5h.008v.008H15V7.5Zm-4.125 3.75h.008v.008h-.008V10.5Zm-4.875 0h.008v.008H5.625V10.5ZM17.25 12h.008v.008h-.008V12Zm-2.625 1.5h.008v.008h-.008V13.5Zm-4.125 0h.008v.008h-.008V13.5Zm-2.625 0h.008v.008H5.625V13.5Zm1.875 3.75h.008v.008H7.5v-.008Zm4.125 0h.008v.008h-.008V16.5Zm4.875-3.75h.008v.008H17.25V12Zm-2.625-1.5h.008v.008h-.008V10.5ZM7.5 12h.008v.008H7.5V12Zm-1.875 1.5h.008v.008H5.625V13.5Z" />
            </svg>
        </template>
        <template x-if="!musicMuted">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.626a4.52 4.52 0 0 1 0 7.962m-11.82 2.626h-.008v.008h.008v-.008ZM15 7.5h.008v.008H15V7.5ZM13.125 12a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5ZM5.625 10.5a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z" />
            </svg>
        </template>
    </button>

    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden flex">
        <div class="hidden lg:flex lg:w-1/2 bg-blue-50 items-center justify-center p-12 perspective-1000">
            <img src="{{ asset('images/logo.png') }}" alt="PSU Logo or Illustration" class="max-w-full h-auto transform animate-rotate-3d ">
        </div>

        <div class="w-full lg:w-1/2 p-12 flex flex-col justify-center" x-data="{ role: '{{ old('role', '') }}', program: '{{ old('program', '') }}' }">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Create Registrar Account</h2>
                <p class="text-gray-500 mt-2">Fill the form to register and access the dashboard.</p>
            </div>

            @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-5 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 text-lg">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-5 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 text-lg">
                </div>

                <div class="mb-4 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Role</label>
                        <select name="role" x-model="role" @change="if (role !== 'Faculty') program = ''" required class="w-full px-5 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 text-lg bg-white">
                            <option value="">Select role</option>
                            <option value="Registrar">Registrar</option>
                            <option value="CED">CED</option>
                            <option value="Faculty">Faculty</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Program</label>
                        <select name="program" x-model="program" :disabled="role !== 'Faculty'" class="w-full px-5 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 text-lg bg-white">
                            <option value="">Select program</option>
                            <option value="Bachelor of Arts in English Language (ABEL)">Bachelor of Arts in English Language (ABEL)</option>
                            <option value="Bachelor of Early Childhood Education (BECED)">Bachelor of Early Childhood Education (BECED)</option>
                            <option value="Bachelor of Secondary Education major in Science">Bachelor of Secondary Education major in Science</option>
                            <option value="Bachelor of Secondary Education major in Filipino">Bachelor of Secondary Education major in Filipino</option>
                            <option value="Bachelor of Science in Mathematics">Bachelor of Science in Mathematics</option>
                            <option value="Bachelor of Science in Information Technology (BSIT)">Bachelor of Science in Information Technology (BSIT)</option>
                            <option value="Bachelor of Science in Architecture (BS Arch)">Bachelor of Science in Architecture (BS Arch)</option>
                            <option value="Bachelor of Science in Civil Engineering (BSCE)">Bachelor of Science in Civil Engineering (BSCE)</option>
                            <option value="Bachelor of Science in Computer Engineering (BSCpE)">Bachelor of Science in Computer Engineering (BSCpE)</option>
                            <option value="Bachelor of Science in Mechanical Engineering (BSME)">Bachelor of Science in Mechanical Engineering (BSME)</option>
                            <option value="Bachelor of Science in Electrical Engineering (BSEE)">Bachelor of Science in Electrical Engineering (BSEE)</option>
                        </select>
                        <p x-show="role !== 'Faculty'" class="text-xs text-gray-500 mt-1">Program is only required for Faculty.</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-5 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 text-lg">
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-5 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 text-lg">
                </div>

                <button type="submit" class="w-full bg-yellow-500 text-white py-3 rounded-xl hover:bg-yellow-600 transition-colors font-semibold text-lg">Register</button>
            </form>

            <p class="mt-8 text-gray-500 text-sm text-center">Already have an account? <a href="/" class="text-yellow-600 font-semibold">Login</a></p>

            <p class="mt-10 text-gray-500 text-sm text-center">&copy; 1979 Pangasinan State University</p>
        </div>
    </div>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const music = document.getElementById('background-music');
            if (music) { music.play().catch(e => {}); }
        });
    </script>

</body>
</html>
