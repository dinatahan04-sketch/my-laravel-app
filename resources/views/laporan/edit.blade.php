@extends('layouts.dashboard')

@section('content')
    <h2>Edit Laporan Kerusakan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('laporan/' . $row->laporan_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="jalan_id" class="form-label fw-bold">Jalan</label>
                    <select name="jalan_id" id="jalan_id" class="form-control" required>
                        <option value="">-- Pilih Jalan --</option>
                        @foreach ($jalan as $l)
                            <option value="{{ $l->jalan_id }}"
                                {{ $row->jalan_id == $l->jalan_id ? 'selected' : '' }}>
                                {{ $l->nama_jalan }} - {{ $l->kecamatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tanggal_laporan" class="form-label fw-bold">Tanggal Laporan</label>
                    <input type="date" class="form-control" name="tanggal_laporan" id="tanggal_laporan" value="{{ $row->tanggal_laporan}}">
                </div>
                <div class="mb-3">
                    <label for="jenis_kerusakan" class="form-label fw-bold">Jenis Kerusakan</label>
                    <input type="text" class="form-control" name="jenis_kerusakan" id="jenis_kerusakan" value="{{ $row->jenis_kerusakan}}">
                </div>
                <div class="mb-3">
                    <label for="tingkat_kerusakan" class="form-label fw-bold">Tingkat Kerusakan</label>
                    <select name="tingkat_kerusakan" id="tingkat_kerusakan" class="form-control">
                        <option value="">-- Pilih Tingkat Kerusakan --</option>
                        <option value="ringan" {{ $row->tingkat_kerusakan == 'ringan' ? 'selected' : '' }}>Ringan</option>
                        <option value="sedang" {{ $row->tingkat_kerusakan == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="berat" {{ $row->tingkat_kerusakan == 'berat' ? 'selected' : '' }}>Berat</option>
                        </select>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                    <textarea class="form-control" name="keterangan" id="keterangan" rows="3">{{ $row->keterangan}}</textarea>
                </div>
                <div class="mb-3">
                    <label for="status_laporan" class="form-label fw-bold">Status Laporan</label>
                    <select name="status_laporan" id="status_laporan" class="form-control">
                        <option value="">-- Pilih Status Laporan --</option>
                        <option value="dilaporkan" {{ $row->status_laporan == 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                        <option value="diproses" {{ $row->status_laporan == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $row->status_laporan == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
                <a href="{{ url('laporan') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
            
        </div>
    </div>
@endsection