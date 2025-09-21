@extends('layouts.app')

@section('title', 'Form Karcis Parkir')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8"> {{-- ukuran form biar cukup besar --}}
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-5">
          <h3 class="text-center mb-4">Form Karcis Parkir</h3>

          <form method="POST" action="{{ route('parking.generate') }}">
            @csrf
            {{-- Plat Kendaraan --}}
            <div class="mb-4">
              <label for="plate" class="form-label fs-5 fw-semibold">Plat Kendaraan:</label>
              <input type="text" name="plate" id="plate" 
                     class="form-control form-control-lg" 
                     placeholder="Contoh: DK 1234 AB" required>
            </div>

            {{-- Jenis Kendaraan --}}
            <div class="mb-4">
              <label for="vehicle_type" class="form-label fs-5 fw-semibold">Jenis Kendaraan:</label>
              <select name="vehicle_type" id="vehicle_type" 
                      class="form-select form-select-lg" required>
                <option value="" disabled selected>Pilih Jenis Kendaraan</option>
                <option value="mobil">🚗 Mobil</option>
                <option value="motor">🏍️ Motor</option>
              </select>
            </div>

            {{-- Tombol --}}
            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">
                Cetak Karcis Parkir
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
