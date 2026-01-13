@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Perbaikan Jalan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('perbaikan') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="laporan_id" class="form-label fw-bold">Laporan Kerusakan</label>
                    <select name="laporan_id" class="form-control" required>
                    <option value="">-- Pilih Laporan --</option>
                    @foreach ($laporan as $l)
                        <option value="{{ $l->laporan_id }}">
                            {{ $l->jalan->nama_jalan ?? '-' }} - {{ $l->jenis_kerusakan }}
                        </option>
                    @endforeach
                </select>
                </div>
                <div class="mb-3">
                    <label for="tanggal_perbaikan" class="form-label fw-bold">Tanggal Perbaikan</label>
                    <input type="date" class="form-control" name="tanggal_perbaikan" id="tanggal_perbaikan">
                </div>
                <div class="mb-3">
                    <label for="metode_perbaikan" class="form-label fw-bold">Metode Perbaikan</label>
                    <input type="text" class="form-control" name="metode_perbaikan" id="metode_perbaikan">
                </div>
                <div class="mb-3">
                    <label for="biaya_perbaikan" class="form-label fw-bold">Biaya Perbaikan</label>
                    <input type="number" class="form-control" name="biaya_perbaikan" id="biaya_perbaikan" step="0.01">
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                    <textarea class="form-control" name="keterangan" id="keterangan" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="status_perbaikan" class="form-label fw-bold">Status Perbaikan</label>
                    <select name="status_perbaikan" id="status_perbaikan" class="form-control">
                        <option value="">-- Pilih Status Perbaikan --</option>
                        <option value="belum" selected>Belum</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                        </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
                <a href="{{ url('perbaikan') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
@endsection