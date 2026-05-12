<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Komando HRD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style> 
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; } 
        #reader { border: none !important; background: transparent; }
        #reader__dashboard_section_csr button { background: #4f46e5 !important; border: none !important; color: white !important; padding: 10px 20px !important; border-radius: 10px !important; font-weight: 600 !important; cursor: pointer; transition: 0.2s; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        #reader__dashboard_section_csr button:hover { background: #4338ca !important; }
        #reader video { border-radius: 12px; border: 4px solid #f8fafc; outline: 1px solid #e2e8f0; }
        
        /* Animasi Tab Transisi Halus */
        .panel { animation: fadeIn 0.4s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="text-slate-800">

    <!-- Topbar Presisi Tinggi -->
    <nav class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between sticky top-0 z-50 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="bg-indigo-600 p-2 rounded-lg">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
            </div>
            <h1 class="text-xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent tracking-tight">Neo<span class="font-medium text-slate-500">Absensi</span></h1>
        </div>

        <!-- FITUR TAB MENU (Memodernisasi Tampilan Admin) -->
        <div class="hidden md:flex bg-slate-100 p-1.5 rounded-xl gap-2 font-semibold">
            <button id="btn-scanner" onclick="switchTab('scanner')" class="tab-btn bg-white text-slate-800 shadow-sm px-6 py-2 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                Mesin Pemindai
            </button>
            <button id="btn-karyawan" onclick="switchTab('karyawan')" class="tab-btn text-slate-500 hover:text-slate-800 px-6 py-2 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Kelola Karyawan
            </button>
            <button id="btn-rekap" onclick="switchTab('rekap')" class="tab-btn text-slate-500 hover:text-slate-800 px-6 py-2 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Laporan Kehadiran
            </button>
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button class="flex items-center gap-2 bg-rose-50 text-rose-600 hover:bg-rose-100 px-5 py-2 rounded-full font-bold transition-colors text-sm border border-rose-200">
                Akhiri Sesi C-Level
            </button>
        </form>
    </nav>

    <!-- NOTIFIKASI SUKSES CRUD -->
    @if(session('success'))
    <div class="max-w-[1400px] mx-auto mt-6 px-6">
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-2xl shadow-sm flex items-center gap-4">
            <div class="bg-emerald-500 text-white p-2 rounded-full"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
            <p class="font-bold">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="max-w-[1400px] mx-auto p-6 md:px-8 mt-2 pb-20">

        <!-- ============================================== -->
        <!-- TAB 1: PANEL MESIN SCANNER (Tampilan Default)  -->
        <!-- ============================================== -->
        <div id="panel-scanner" class="panel w-full flex flex-col md:flex-row gap-8 items-start justify-center">
            
            <div class="w-full lg:w-6/12 bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <div class="flex items-center gap-4 mb-8">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-2xl">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Kamera Kehadiran</h2>
                        <p class="text-slate-500 font-medium">Sistem radar Siaga menunggu input QR dari pegawai.</p>
                    </div>
                </div>
                
                <div id="reader" class="w-full rounded-2xl overflow-hidden mb-2 bg-slate-50 border-2 border-dashed border-indigo-200 relative min-h-[300px] flex items-center justify-center p-2"></div>
                
                <div id="result" class="mt-4 transition-all duration-300 transform scale-95 opacity-0"></div>
            </div>

            <!-- Petunjuk Pengguna -->
            <div class="w-full lg:w-4/12 flex flex-col gap-4 mt-12">
                <div class="bg-indigo-50 border border-indigo-100 p-6 rounded-3xl shadow-sm relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 opacity-10">
                        <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 3.8L18.2 19H5.8L12 5.8zM11 10h2v5h-2v-5zm0 6h2v2h-2v-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-indigo-900 mb-2 relative z-10">Sistem Cooldown Pintar</h3>
                    <p class="text-indigo-800/80 font-medium leading-relaxed relative z-10">
                        Mencegah scan dobel! Sistem menolak Absen Pulang jika Karyawan baru saja Absen Masuk kurang dari <strong class="text-indigo-900">2 Jam</strong> yang lalu. Tidak ada lagi celah spam.
                    </p>
                </div>
            </div>

        </div>

        <!-- ============================================== -->
        <!-- TAB 2: PANEL CRUD KELOLA KARYAWAN              -->
        <!-- ============================================== -->
        <div id="panel-karyawan" class="panel hidden w-full flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- Kolom Form Tambah (CREATE) -->
            <div class="w-full lg:w-4/12 bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sticky top-28">
                <h2 class="text-2xl font-bold text-slate-800 mb-2 tracking-tight">Daftarkan Karyawan</h2>
                <p class="text-sm font-medium text-slate-500 mb-8 border-b border-slate-100 pb-6">Tambahkan anggota baru ke dalam sistem terpusat. (Password login default: <code class="bg-slate-100 px-2 rounded">12345678</code>)</p>
                
                <form action="/admin/karyawan" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" class="w-full bg-slate-50 border-2 border-slate-200 focus:border-indigo-500 px-4 py-3 rounded-xl font-medium outline-none transition-all" placeholder="Anton Syahputra" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email Login</label>
                        <input type="email" name="email" class="w-full bg-slate-50 border-2 border-slate-200 focus:border-indigo-500 px-4 py-3 rounded-xl font-medium outline-none transition-all" placeholder="anton@perusahaan.com" required>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Usia</label>
                            <input type="number" name="age" class="w-full bg-slate-50 border-2 border-slate-200 focus:border-indigo-500 px-4 py-3 rounded-xl font-medium outline-none" placeholder="cth: 24" required>
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Masa Jabatan</label>
                            <input type="text" name="length_of_work" class="w-full bg-slate-50 border-2 border-slate-200 focus:border-indigo-500 px-4 py-3 rounded-xl font-medium outline-none" placeholder="cth: 2 Tahun" required>
                        </div>
                    </div>
                    <button class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-600/30 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Simpan Anggota Baru
                    </button>
                </form>
            </div>

            <!-- Kolom Tabel List & Hapus (READ & DELETE) -->
            <div class="w-full lg:w-8/12 bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <div class="flex justify-between items-end mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-1 tracking-tight">Buku Personalia</h2>
                        <p class="text-slate-500 font-medium">Anda memiliki {{ count($users) }} Karyawan Aktif.</p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest w-[40%]">Nama & Email</th>
                                <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest w-[20%]">Usia</th>
                                <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest w-[20%]">Masa Bakti</th>
                                <th class="py-4 px-6 font-bold text-slate-400 uppercase text-xs tracking-widest text-right w-[20%]">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($users as $index => $u)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="bg-gradient-to-tr from-indigo-100 to-indigo-50 text-indigo-700 font-bold h-10 w-10 rounded-full flex items-center justify-center shrink-0 border border-indigo-200">
                                            {{ substr($u->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $u->name }}</p>
                                            <p class="text-xs text-slate-500 font-medium mt-0.5">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-slate-600 font-medium">{{ $u->age }} Thn</td>
                                <td class="py-4 px-6 text-slate-600 font-medium">
                                    <span class="bg-slate-100 border border-slate-200 text-slate-700 py-1 px-3 rounded-md text-xs font-bold">{{ $u->length_of_work }}</span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <!-- Logika Hapus (DELETE) -->
                                    <form action="/admin/karyawan/{{ $u->id }}" method="POST" onsubmit="return confirm('Sangat Bahaya! Data akan musnah utuh. Lanjutkan?');">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-2 rounded-lg transition-colors inline-block" title="Hapus Permanen">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            @if(count($users) == 0)
                            <tr><td colspan="4" class="text-center py-10 text-slate-500 font-medium italic">Data Kosong Melompong. Silakan tambah data di kolom samping.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- ============================================== -->
        <!-- TAB 3: PUSAT REKAP ABSENSI HARIAN              -->
        <!-- ============================================== -->
        <div id="panel-rekap" class="panel hidden w-full">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 relative overflow-hidden">
                <!-- Motif Ornamen Laporan -->
                <div class="absolute right-0 top-0 opacity-5 pointer-events-none">
                     <svg class="w-96 h-96" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"></path></svg>
                </div>

                <div class="flex items-end justify-between mb-8 z-10 relative">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Rekapitulasi Absen Hari Ini</h2>
                        <h3 class="text-indigo-600 font-bold mt-2 bg-indigo-50 inline-block px-4 py-1 rounded-full">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</h3>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl text-right">
                        <p class="text-xs font-bold text-emerald-800 uppercase tracking-widest mb-1">Kehadiran Positif</p>
                        <p class="text-3xl font-extrabold text-emerald-600">{{ count($attendances) }} <span class="text-sm font-semibold text-emerald-500">Personel</span></p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200 relative z-10">
                    <table class="w-full text-left bg-white">
                        <thead class="bg-slate-800 text-white">
                            <tr>
                                <th class="py-5 px-6 font-bold uppercase text-xs tracking-widest w-[5%]">ID</th>
                                <th class="py-5 px-6 font-bold uppercase text-xs tracking-widest w-[35%]">Nama Pekerja</th>
                                <th class="py-5 px-6 font-bold uppercase text-xs tracking-widest text-center w-[20%]">Jam Masuk</th>
                                <th class="py-5 px-6 font-bold uppercase text-xs tracking-widest text-center w-[20%]">Jam Beranjak</th>
                                <th class="py-5 px-6 font-bold uppercase text-xs tracking-widest text-center w-[20%]">Status Terminal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($attendances as $absen)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4 px-6 text-slate-400 font-bold">#{{ $absen->id }}</td>
                                <td class="py-4 px-6 font-bold text-slate-800">{{ $absen->user->name }}</td>
                                
                                <td class="py-4 px-6 text-center">
                                    <span class="bg-blue-50 text-blue-700 py-1.5 px-4 rounded-full font-bold border border-blue-200 shadow-sm leading-none inline-block">
                                        {{ $absen->time_in }}
                                    </span>
                                </td>
                                
                                <td class="py-4 px-6 text-center">
                                    @if($absen->time_out)
                                        <span class="bg-emerald-50 text-emerald-700 py-1.5 px-4 rounded-full font-bold border border-emerald-200 shadow-sm leading-none inline-block">
                                            {{ $absen->time_out }}
                                        </span>
                                    @else
                                        <span class="text-slate-300 font-bold line-through">00:00:00</span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-center">
                                    @if($absen->time_out)
                                        <span class="text-emerald-500 font-bold text-sm bg-emerald-50 px-3 py-1 rounded-md">✅ Tuntas Harian</span>
                                    @else
                                        <span class="text-amber-500 font-bold text-sm bg-amber-50 px-3 py-1 rounded-md">⏳ Sedang Bertugas</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            
                            @if(count($attendances) == 0)
                            <tr><td colspan="5" class="py-16 text-center text-slate-500">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 border-2 border-slate-200/50">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4M12 20V4"></path></svg>
                                </div>
                                <p class="font-bold text-lg text-slate-600">Kosong Mengkhawatirkan</p>
                                <p class="text-sm font-medium">Belum ada nyawa yang melakukan pemindaian hari ini.</p>
                            </td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- LOGIKA KAMERA SCANNER (Tidak Ada Perubahan, Tetap Sempurna) -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        // Logika Perpindahan Panel Menu (TAB) Bebas Loading
        function switchTab(tabId) {
            document.querySelectorAll('.panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('panel-' + tabId).classList.remove('hidden');
            
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('bg-white', 'text-slate-800', 'shadow-sm');
                b.classList.add('text-slate-500');
            });
            const activeBtn = document.getElementById('btn-' + tabId);
            activeBtn.classList.remove('text-slate-500');
            activeBtn.classList.add('bg-white', 'text-slate-800', 'shadow-sm');
        }

        // Kode Inti Kamera Suara & Scan
        function playBeep(isSuccess) {
            const actx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = actx.createOscillator();
            const gain = actx.createGain();
            osc.connect(gain); gain.connect(actx.destination);
            osc.frequency.value = isSuccess ? 1200 : 250; 
            osc.type = isSuccess ? 'sine' : 'sawtooth';
            osc.start();
            gain.gain.exponentialRampToValueAtTime(0.00001, actx.currentTime + (isSuccess ? 0.1 : 0.4));
            osc.stop(actx.currentTime + (isSuccess ? 0.1 : 0.4));
        }

        function onScanSuccess(decodedText) {
            html5QrcodeScanner.pause();
            fetch('/admin/scan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ qr_token: decodedText })
            }).then(r => r.json()).then(data => {
                let stat = document.getElementById('result');
                playBeep(data.success);
                
                stat.classList.remove('opacity-0', 'scale-95');
                stat.classList.add('opacity-100', 'scale-100');

                if(data.success) {
                    stat.innerHTML = `<div class="mt-4 flex items-center gap-4 bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-2xl shadow-sm"><div class="bg-emerald-500 text-white p-2 rounded-full shrink-0"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div><p class="font-bold relative top-[2px]">${data.message}</p></div>`;
                } else {
                    stat.innerHTML = `<div class="mt-4 flex items-center gap-4 bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-xl shadow-sm"><div class="bg-rose-500 text-white p-2 rounded-full shrink-0"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></div><p class="font-bold text-sm leading-tight">${data.message}</p></div>`;
                }

                setTimeout(() => {
                    stat.classList.remove('opacity-100', 'scale-100');
                    stat.classList.add('opacity-0', 'scale-95');
                    setTimeout(() => { stat.innerHTML = ''; html5QrcodeScanner.resume(); }, 300);
                }, 4000);
            });
        }
        let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>
