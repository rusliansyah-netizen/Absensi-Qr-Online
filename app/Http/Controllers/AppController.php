<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Attendance;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class AppController extends Controller
{
    // 1. HALAMAN LOGIN & LOGIKA AUTH
    public function loginView()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::user()->role == 'admin') return redirect('/admin');
            return redirect('/karyawan');
        }
        return back()->with('error', 'Email atau Password Salah!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    // 2. DASHBOARD KARYAWAN & LOGIKA GENERATE QR
    public function karyawanDashboard()
    {
        if (Auth::user()->role !== 'karyawan') return redirect('/admin');

        $dataQR = json_encode([
            'user_id' => Auth::id(),
            'expired_at' => now()->addSeconds(60)->timestamp
        ]);

        $token = Crypt::encryptString($dataQR);
        $qrCode = QrCode::size(250)->generate($token);

        // Ambil riwayat absen Karyawan yang sedang login (Maks 7 hari terakhir)
        $riwayat = \App\Models\Attendance::where('user_id', Auth::id())
                        ->orderBy('date', 'desc')
                        ->limit(7)->get();

        return view('karyawan', compact('qrCode', 'riwayat'));
    }

    // 3. DASHBOARD ADMIN & BACA DATA (Read)
    public function adminDashboard()
    {
        if (Auth::user()->role !== 'admin') return redirect('/karyawan');
        
        // Ambil data untuk Tabel Direktori
        $users = User::where('role', 'karyawan')->get();
        
        // Ambil data untuk Tabel Rekap (Fitur Baru: History Absensi)
        $attendances = Attendance::with('user')->whereDate('date', date('Y-m-d'))->orderBy('time_in', 'desc')->get();
        
        return view('admin', compact('users', 'attendances'));
    }

    // -- AWAL DARI PENGGEBRAKAN Fitur Administrator Jilid 2 --
    // 4. LOGIKA CRUD: Tambah Karyawan Baru (Create)
    public function storeKaryawan(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('12345678'), // Sandi baku karyawan
            'role' => 'karyawan',
            'age' => $request->age,
            'length_of_work' => $request->length_of_work
        ]);
        return back()->with('success', 'Anggota Baru Sukses Didaftarkan!');
    }

    // 5. LOGIKA CRUD: Hapus Karyawan (Delete)
    public function destroyKaryawan($id)
    {
        User::destroy($id);
        return back()->with('success', 'Akun Karyawan Berhasil Dicabut!');
    }

    // 6. LOGIKA SCANNER DENGAN COOLDOWN SCAN
    public function processScan(Request $request)
    {
        try {
            $data = json_decode(Crypt::decryptString($request->qr_token));

            // Cek Waktu EXPIRED QR Code
            if (now()->timestamp > $data->expired_at) {
                return response()->json(['success' => false, 'message' => 'QR Code Kedaluwarsa! Silakan Generate QR Terkini.']);
            }

            $user = User::find($data->user_id);
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Akses Ilegal Terdeteksi.']);
            }

            $today = date('Y-m-d');
            $timeNow = date('H:i:s');
            $absensi = Attendance::where('user_id', $user->id)->where('date', $today)->first();

            if ($absensi) {
                if ($absensi->time_out == null) {
                    
                    // -- FITUR BARU: Validasi Logika Jeda Scan/Cooldown Anti Double Scan
                    // Paksa karyawan minimal bekerja 2 Jam (7200 detik) dari titik time_in
                    $waktuMasuk = Carbon::parse($absensi->time_in);
                    if (now()->diffInSeconds($waktuMasuk) < 7200) {
                       return response()->json([
                           'success' => false, 
                           'message' => 'DITOLAK! Anda baru saja mencatat absen masuk kurang dari 2 Jam lalu.'
                       ]);
                    }

                    // Lolos Logika
                    $absensi->update(['time_out' => $timeNow]);
                    return response()->json(['success' => true, 'message' => 'Absen PULANG Berhasil: ' . $user->name]);
                }
                return response()->json(['success' => false, 'message' => 'DITOLAK! Personel ini telah purna jadwal operasi harian.']);
            }

            Attendance::create(['user_id' => $user->id, 'date' => $today, 'time_in' => $timeNow]);
            return response()->json(['success' => true, 'message' => 'Absen MASUK Berhasil: ' . $user->name]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Sandi QR Rusak / Tidak Valid!']);
        }
    }
}
