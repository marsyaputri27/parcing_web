<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ParkingTransaction;
use Carbon\Carbon; // library tanggal
use SimpleSoftwareIO\QrCode\Facades\QrCode; // untuk qr code
use Milon\Barcode\DNS1D; // untuk barcode
use App\Models\Setting;

class ParkingController extends Controller
{
    private function formatRupiah($number)// buat fungsi private untuk rupiah
    {
        return 'Rp ' . number_format($number, 0, ',', '.'); // ubah format angka ke rupiah
    }

    public function index()
    {
        // Halaman form input
        return view('parking.index');
    }
        public function form()
    {
        // Halaman form input
        return view('parking.form');
    }

        public function scan()
    {
        // Halaman form input
        return view('parking.scan');
    }

    // Tampilkan form input kendaraan yang hanya isi plat kendaraan dan jenis 
    public function showForm()
    {
        return view('parking.form');
    }

    // Simpan data awal setelah membuat form disini setelah itu nanti lanjut membuat qrcode
    // nah store berfungsi untuk menyimpan data yang sudah kita isi di file form dan simpan ke database sebelum di buatkan QR atau barcode
    public function store(Request $request)
    {
        $request->validate([
            'plate'        => 'required|string|max:20', // plate wajib diisi dengan string max 20
            'vehicle_type' => 'required|in:mobil,motor',// diisi dengan mobil atau motor
        ]);

       $parking = ParkingTransaction::create([ 
            'plate'         => strtoupper($request->plate), // strtoupper itu artinya konsisten pakek huruf kapital
            'vehicle_type'  => strtolower($request->vehicle_type),//strtolower itu konsisten dengan huruf kecil
            'entry_time'    => now(),//gunakan jam sekarang
            'qr_code'       => null,
            'duration_hours'=> 0,   // default
            'amount'        => 0,   // default
        ]);

        // setelah simpan, redirect ke receipt pake ID
        return redirect()->route('parking.receipt', ['id' => $parking->id]);
    }

    // Generate QR code setelah input data + simpan DB
public function generateQr(Request $request)
{
    // Validasi input
    $request->validate([
        'plate'        => 'required|string|max:20',
        'vehicle_type' => 'required|in:mobil,motor',
    ]);

    // Simpan transaksi baru
    $trx = ParkingTransaction::create([
        'plate'         => strtoupper($request->plate),
        'vehicle_type'  => strtolower($request->vehicle_type),
        'entry_time'    => now(),
        'duration_hours'=> 0,
        'amount'        => 0,
    ]);

    // panggil setting agar nanti bisa sesuaikan pengguna mau barcode atau qrcode
    $setting = Setting::first();

    $barcode1D = null;
    $qrcode    = null;

    if ($setting && $setting->ticket_type === 'barcode') {
        // Barcode 1D langsung di tampilakan dalam bentuk html menggunakan grtBarcodeHTML
        $barcode1D = (new DNS1D)->getBarcodeHTML((string)$trx->id, 'C39');
    } else {
        // QR Code — kita pastikan output sama-sama ID transaksi
        $qrcode = QrCode::size(150)->generate((string)$trx->id);
    }

    // Kirim ke view
    return view('parking.qrcode', [
        'trx'       => $trx,
        'barcode1D' => $barcode1D,
        'qrcode'    => $qrcode,
        'setting'   => $setting,
    ]);
}

public function fillFromQr(Request $request)
{
    $raw   = trim($request->qr_raw);
    $plate = trim($request->plate);

    $trx = null;

    if (!empty($raw)) {
        // Kalau pakai QR/barcode
        $id  = preg_replace('/[^0-9]/', '', $raw);
        $trx = ParkingTransaction::find($id);
    } elseif (!empty($plate)) {
        // Kalau pakai plat nomor (ambil transaksi terakhir dengan plat tsb)
        $trx = ParkingTransaction::where('plate', $plate)->latest()->first();
    } else {
        return back()->with('error', "Silakan scan tiket atau masukkan plat nomor!");
    }

    if (!$trx) {
        return back()->with('error', "Data transaksi tidak ditemukan.");
    }

    // Hitung biaya otomatis
    $exitTime = now();
    $hours    = max(1, $exitTime->diffInHours($trx->entry_time));
    $amount   = $this->calculateAmount($hours, $trx->vehicle_type);

    return view('parking.index', [
        'trx'            => $trx,
        'exit_time'      => $exitTime,
        'duration_hours' => $hours,
        'currency'       => $this->formatRupiah($amount),
    ]);
}


    // Tampilkan receipt berdasarkan transaksi ID
public function receipt($id)
{
    $parking = ParkingTransaction::findOrFail($id);

    $exitTime = $parking->exit_time ?? now();

    $hours = $exitTime->diffInHours($parking->entry_time);
    if ($hours === 0) {
        $hours = 1;
    }

    $biaya = $this->calculateAmount($hours, $parking->vehicle_type);

    // update data transaksi
    $parking->exit_time      = $exitTime;
    $parking->duration_hours = $hours;
    $parking->amount         = $biaya;
    $parking->save();

    // ambil setting untuk dikirim ke view
    $setting = Setting::first();

    return view('parking.receipt', [
        'trx'            => $parking,
        'exit_time'      => $exitTime,
        'duration_hours' => $hours,
        'currency'       => $this->formatRupiah($biaya),
        'setting'        => $setting, // tambahkan ini
    ]);
}


    public function report(Request $request)
    {
        $date = $request->get('date'); // ambil dari query string

        $query = ParkingTransaction::query();

        if ($date) {
            // filter berdasarkan tanggal
            $query->whereDate('entry_time', $date);
        }

        // ambil list transaksi
        $list = $query->orderBy('entry_time', 'asc')->get();

        // total harian atau keseluruhan
        $total = $list->sum('amount');

        return view('parking.report', [
            'date'  => $date, // bisa null
            'list'  => $list,
            'total' => $this->formatRupiah($total),
        ]);
    }

    private function calculateAmount(int $hours, string $vehicle): int
    {
        // Aturan tarif beda kendaraan
        $tarifAwalMobil = 3000; //2 jam
        $tarifPerJamMobil = 2000;

        $tarifAwalMotor = 2000; // 2 jam
        $tarifPerJamMotor = 1000;

        if ($vehicle === 'mobil') {
            if ($hours <= 2) {
                return $tarifAwalMobil;
            }
            return $tarifAwalMobil + ($hours - 2) * $tarifPerJamMobil;
        }

        if ($vehicle === 'motor') {
            if ($hours <= 2) {
                return $tarifAwalMotor;
            }
            return $tarifAwalMotor + ($hours - 2) * $tarifPerJamMotor;
        }

        // fallback (kalau ada input aneh)
        return 0;
    }
}
