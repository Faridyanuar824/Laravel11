<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Aplikasi Manajemen Karyawan')</title>
    
    {{-- Menggunakan Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body class="bg-gray-50 font-sans antialiased">

    {{-- NAVIGASI UTAMA YANG SUDAH BENAR --}}
    <nav class="bg-pink-700 shadow-lg">
        <div class="container px-6 py-4 mx-auto">
            <div class="flex items-center justify-between">
                {{-- Judul di Kiri --}}
                <div class="text-xl font-bold text-white">
                    <a href="/" class="hover:text-blue-200">Manajemen Staf</a>
                </div>
                
                {{-- Kumpulan Link di Kanan --}}
                <div class="flex space-x-2">
                    <a href="{{ route('employees.index') }}" class="px-3 py-2 text-blue-100 rounded-md hover:bg-blue-600">Karyawan</a>
                    <a href="{{ route('departments.index') }}" class="px-3 py-2 text-blue-100 rounded-md hover:bg-blue-600">Departemen</a>
                    <a href="{{ route('positions.index') }}" class="px-3 py-2 text-blue-100 rounded-md hover:bg-blue-600">Jabatan</a>
                    <a href="{{ route('attendances.index') }}" class="px-3 py-2 text-blue-100 rounded-md hover:bg-blue-600">Absensi</a>
                    <a href="{{ route('salaries.index') }}" class="px-3 py-2 text-blue-100 rounded-md hover:bg-blue-600">Gaji</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- KONTEN UTAMA DARI SETIAP HALAMAN --}}
    <main class="container px-6 py-8 mx-auto">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="py-6 mt-8 text-center">
        <p class="text-gray-500">&copy; {{ date('Y') }} Perusahaan Anda. All Rights Reserved.</p>
    </footer>

</body>
</html>


