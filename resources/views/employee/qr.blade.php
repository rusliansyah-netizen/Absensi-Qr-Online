<!DOCTYPE html>
<html>
<head>
    <title>ID Card - {{ $employee->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 border-2 border-gray-800 rounded-lg shadow-2xl text-center">
        <h1 class="text-3xl font-extrabold">{{ $employee->name }}</h1>
        <p class="text-lg text-gray-600 mb-6 font-semibold">{{ $employee->length_of_work }} Bekerja</p>

        <div class="mx-auto border-4 border-gray-900 p-4 inline-block rounded-xl">
            {!! $qrInfo !!}
        </div>
        
        <p class="mt-6 text-sm text-gray-500 font-bold tracking-widest text-uppercase">Tunjukkan ke Kamera Absen</p>
    </div>
</body>
</html>
