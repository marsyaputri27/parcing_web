@extends('layouts.note')

@section('content')
  @if($setting)
    <div class="ticket-header">
      @if($setting->logo)
        <img src="{{ asset('storage/'.$setting->logo) }}" class="ticket-logo">
      @endif
      <div class="company-info">
        <span class="company-name">Parkir {{ $setting->company_name }}</span>
        <span>{{ $setting->address }}</span><br>
        <span>Telp: {{ $setting->phone }} | Email: {{ $setting->email }}</span>
      </div>
    </div>
  @endif

  <table>
    <tr>
      <td class="label">Plat</td>
      <td>: {{ $trx->plate }}</td>
    </tr>
    <tr>
      <td class="label">Kendaraan</td>
      <td>: {{ $trx->vehicle_type }}</td>
    </tr>
    <tr>
      <td class="label">Masuk</td>
      <td>: {{ $trx->entry_time->format('d-m-Y H:i') }}</td>
    </tr>
  </table>

  <div class="line"></div>

  <div class="barcode">
    <p>Kode Transaksi</p>
    <div class="transaksid1">{!! $barcode1D !!}</div>
    <div class="transaksid2">{!! $qrcode !!}</div>
  </div>

  <div class="line"></div>
  <p class="footer">Terima Kasih<br>Simpan tiket ini</p>
@endsection

<a class="back" href="{{ route('parking.form') }}">Kembali</a>

@section('scripts')
<script>
document.addEventListener("keydown", async function(e) {
    if (e.key === "Enter") {
        e.preventDefault();

        let trxId = {{ $trx->id }};

        try {
            // Cetak nota (Laravel)
            await fetch(`/print/qr/${trxId}`);
          
            console.log("QR dicetak");

            // Buka plang (Laravel → Node → Arduino)
            let res = await fetch(`/open-gate?trxId=${trxId}`);
            let data = await res.json();
            console.log("Gateway response:", data);

        } catch (err) {
            console.error("❌ Gagal eksekusi:", err);
        }
    }
});
</script>
@endsection