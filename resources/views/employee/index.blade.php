<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-10">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Daftar 15 Karyawan (Data CRUD)</h1>
        
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-800 text-white">
                    <th class="p-3 border">Nama Lengkap</th>
                    <th class="p-3 border">Usia</th>
                    <th class="p-3 border">Lama Bekerja</th>
                    <th class="p-3 border text-center">ID Card (QR Code)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                <tr>
                    <td class="p-3 border font-semibold">{{ $emp->name }}</td>
                    <td class="p-3 border">{{ $emp->age }} Tahun</td>
                    <td class="p-3 border">{{ $emp->length_of_work }}</td>
                    <td class="p-3 border text-center">
                        <a href="/pengurus/qr/{{ $emp->id }}" target="_blank" class="bg-blue-600 text-white px-4 py-1 flex-inline rounded hover:bg-blue-700">
                            Lihat & Cetak QR
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
