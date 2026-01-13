@extends('layouts.dashboard')

@section('content')
    <h2>Edit Perbaikan Jalan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('perbaikan/' . $row->perbaikan_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="laporan_id" class="form-label fw-bold">Laporan Kerusakan</label>
                    <select name="laporan_id" id="laporan_id" class="form-control" required>
                        <option value="">-- Pilih Laporan Kerusakan --</option>
                        @foreach ($laporan as $l)
                            <option value="{{ $l->laporan_id }}"
                                {{ $row->laporan_id == $l->laporan_id ? 'selected' : '' }}>
                                {{ $l->jalan->nama_jalan ?? '-' }} - {{ $l->jenis_kerusakan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tanggal_perbaikan" class="form-label fw-bold">Tanggal Perbaikan</label>
                    <input type="date" class="form-control" name="tanggal_perbaikan" id="tanggal_perbaikan" value="{{ $row->tanggal_perbaikan}}">
                </div>
                <div class="mb-3">
                    <label for="metode_perbaikan" class="form-label fw-bold">Metode Perbaikan</label>
                    <input type="text" class="form-control" name="metode_perbaikan" id="metode_perbaikan" value="{{ $row->metode_perbaikan}}">
                </div>
                <div class="mb-3">
                    <label for="biaya_perbaikan" class="form-label fw-bold">Biaya Perbaikan</label>
                    <input type="number" class="form-control" name="biaya_perbaikan" id="biaya_perbaikan" value="{{ $row->biaya_perbaikan}}" step="0.01">
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                    <textarea class="form-control" name="keterangan" id="keterangan" rows="3">{{ $row->keterangan}}</textarea>
                </div>
                <div class="mb-3">
                    <label for="status_perbaikan" class="form-label fw-bold">Status Perbaikan</label>
                    <select name="status_perbaikan" id="status_perbaikan" class="form-control">
                        <option value="">-- Pilih Status Perbaikan --</option>
                        <option value="belum" {{ $row->status_perbaikan == 'belum' ? 'selected' : '' }}>Belum</option>
                        <option value="proses" {{ $row->status_perbaikan == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ $row->status_perbaikan == 'selesai' ? 'selected' : '' }}>Selesai</option>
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