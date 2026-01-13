@extends('layouts.dashboard')

@section('content')
    <h2>Edit Jalan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('jalan/' . $row->jalan_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_jalan" class="form-label fw-bold">Nama Jalan</label>
                    <input type="text" class="form-control" name="nama_jalan" id="nama_jalan" value="{{ $row->nama_jalan}}">
                </div>
                <div class="mb-3">
                    <label for="kecamatan" class="form-label fw-bold">Kecamatan</label>
                    <input type="text" class="form-control" name="kecamatan" id="kecamatan" value="{{ $row->kecamatan}}">
                </div>
                <div class="mb-3">
                    <label for="kelurahan" class="form-label fw-bold">Kelurahan</label>
                    <input type="text" class="form-control" name="kelurahan" id="kelurahan" value="{{ $row->kelurahan}}">
                </div>
                <div class="mb-3">
                    <label for="panjang_jalan" class="form-label fw-bold">Panjang Jalan</label>
                    <input type="text" class="form-control" name="panjang_jalan" id="panjang_jalan" value="{{ $row->panjang_jalan}}">
                </div>
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
                <a href="{{ url('jalan') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
            
        </div>
    </div>
@endsection