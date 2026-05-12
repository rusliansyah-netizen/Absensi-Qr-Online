<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Personalia - Profil Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; } 
    </style>
</head>
<body class="text-slate-800">

    <nav class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between sticky top-0 z-50 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="bg-indigo-600 p-2 rounded-lg">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
            </div>
            <h1 class="text-xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent tracking-tight">Neo<span class="font-medium text-slate-500">Absensi</span></h1>
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button class="flex items-center gap-2 bg-slate-100 text-slate-600 hover:text-slate-800 hover:bg-slate-200 px-5 py-2 rounded-full font-bold transition-colors text-sm border border-slate-200">
                Keluar (Sign Out)
            </button>
        </form>
    </nav>

    <div class="max-w-[1400px] mx-auto p-6 md:p-8 flex flex-col xl:flex-row gap-8 items-start pb-20">

        <div class="w-full xl:w-4/12 flex flex-col gap-6 sticky top-28">
            
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 flex items-center gap-5">
                <div class="h-16 w-16 rounded-full bg-gradient-to-tr from-indigo-100 to-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-700 font-extrabold text-2xl shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight leading-none mb-1.5">{{ Auth::user()->name }}</h2>
                    <p class="text-slate-500 font-medium text-sm">{{ Auth::user()->email }} • Masa Bakti: <span class="font-bold text-slate-700">{{ Auth::user()->length_of_work }}</span></p>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 text-center relative overflow-hidden">
                <h3 class="text-xl font-bold text-slate-800 mb-2">Tiket Hadir Pribadi</h3>
                <p class="text-slate-500 text-sm font-medium mb-4">Segera sorotkan kode dinamis ini ke Kamera Induk.</p>

                <div id="qr-container" class="flex flex-col items-center justify-center border-t border-slate-100 mt-4 pt-4">
                    <div class="p-3 bg-white rounded-2xl border-4 border-slate-100 shadow-sm mb-4 inline-block">
                        {!! $qrCode !!}
                    </div>
                    
                    <div class="flex items-center justify-center gap-2 rounded-full bg-rose-50 px-5 py-2 border border-rose-200 text-rose-600 text-sm">
                        <svg class="h-4 w-4 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="font-bold tracking-wide">Hangus dalam: <span id="countdown">60</span> Detik</p>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="w-full xl:w-8/12 bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Kliping Log Absensi</h2>
                    <p class="text-slate-500 font-medium mt-1">Catatan jam masuk dan jam beranjak hari-hari terakhir Anda.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest w-[30%]">Tanggal</th>
                            <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest text-center w-[25%]">Waktu Check-In</th>
                            <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest text-center w-[25%]">Waktu Check-Out</th>
                            <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest text-right w-[20%]">Performa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($riwayat as $rekam)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="py-5 px-6">
                                <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($rekam->date)->translatedFormat('l, d F Y') }}</p>
                                @if(\Carbon\Carbon::parse($rekam->date)->isToday())
                                    <p class="text-xs font-bold text-indigo-600 mt-1">Hari Ini</p>
                                @endif
                            </td>
                            
                            <td class="py-5 px-6 text-center">
                                <span class="bg-blue-50 text-blue-700 py-1.5 px-4 rounded-full font-bold border border-blue-200 shadow-sm leading-none inline-block">
                                    {{ $rekam->time_in }}
                                </span>
                            </td>
                            
                            <td class="py-5 px-6 text-center">
                                @if($rekam->time_out)
                                    <span class="bg-emerald-50 text-emerald-700 py-1.5 px-4 rounded-full font-bold border border-emerald-200 shadow-sm leading-none inline-block">
                                        {{ $rekam->time_out }}
                                    </span>
                                @else
                                    <span class="text-slate-300 font-bold line-through">00:00:00</span>
                                @endif
                            </td>

                            <td class="py-5 px-6 text-right">
                                @if($rekam->time_out)
                                    <span class="text-emerald-500 font-bold text-sm bg-emerald-50 p-2 rounded-md">✅ Tuntas</span>
                                @else
                                    <span class="text-amber-500 font-bold text-sm bg-amber-50 p-2 rounded-md">⏳ Bertugas</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach

                        @if(count($riwayat) == 0)
                        <tr>
                            <td colspan="4" class="text-center py-10">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </div>
                                <p class="font-bold text-slate-600">Belum Ada Riwayat Kerja</p>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        window.onload = function() {
            let waktu = 60;
            let timerEl = document.getElementById('countdown');
            
            let counter = setInterval(() => {
                waktu--;
                timerEl.innerText = waktu;
                
                if(waktu <= 0) {
                    clearInterval(counter);
                    window.location.reload(); 
                }
            }, 1000);
        }
    </script>
</body>
</html>
