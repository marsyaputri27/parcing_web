@extends('layouts.app')

@section('title', 'Laporan Parkir')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-10"> {{-- dibuat lebih lebar untuk tabel --}}
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-5">

          {{-- Judul --}}
          <h3 class="text-center mb-4">📊 Laporan Transaksi Parkir</h3>

          {{-- Form Filter Tanggal --}}
          <form method="GET" action="{{ route('parking.report') }}" class="row g-3 align-items-end mb-4 no-print">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Tanggal</label>
              <input type="date" name="date" value="{{ $date }}" class="form-control form-control-lg">
            </div>
            <div class="col-md-3">
              <button class="btn btn-primary btn-lg w-100">Tampilkan</button>
            </div>
          </form>

          {{-- Tabel Laporan --}}
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Plat</th>
                  <th>Masuk</th>
                  <th>Keluar</th>
                  <th>Durasi (jam)</th>
                  <th>Biaya (Rp)</th>
                  <th>Waktu Simpan</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($list as $trx)
                  <tr>
                    <td>{{ $trx->id }}</td>
                    <td>{{ $trx->plate }}</td>
                    <td>{{ $trx->entry_time ? $trx->entry_time->format('d-m-Y H:i') : '-' }}</td>
                    <!---nah ini itu maksudnya begini, kalo dia sudah scan dan keluar nota kan sudah ada exit_time nya isiin sesuai data kalo belum maka isiin belum keluar--->
                    <td>{{ $trx->exit_time ? $trx->exit_time->format('d-m-Y H:i') : 'Belum Keluar' }}</td>
                    <td>{{ $trx->duration_hours ?? '-' }}</td>
                    <td>{{ $trx->amount ? number_format($trx->amount, 0, ',', '.') : '-' }}</td>
                    <td>{{ $trx->created_at ? $trx->created_at->format('d-m-Y H:i') : '-' }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada transaksi pada tanggal ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          {{-- Total Pemasukan --}}
          <div class="alert alert-info mt-4 fs-5">
            <b>Total Pemasukan: Rp {{ $total }}</b>
          </div>

          {{-- Tombol Cetak --}}
          <div class="text-end no-print">
            <button onclick="window.print()" class="btn btn-outline-success btn-lg">
              🖨 Cetak Laporan
            </button>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
