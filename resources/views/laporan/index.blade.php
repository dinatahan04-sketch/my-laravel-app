@extends('layouts.dashboard')

@section('content')

    <h2>Laporan Kerusakan</h2>

    <a href="{{ url('laporan/create') }}" class="btn btn-primary mb-3">Tambah Data Laporan Kerusakan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Jalan</th>
                <th>Tanggal Laporan</th>
                <th>Jenis Kerusakan</th>
                <th>Tingkat Kerusakan</th>
                <th>Keterangan</th>
                <th>Status Laporan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>
                        {{ $row->jalan->nama_jalan ?? '-' }} <br>
                        <small>
                            {{ $row->jalan->kelurahan ?? '-' }} - {{ $row->jalan->kecamatan ?? '-' }}
                        </small>
                    </td>
                    <td>{{ $row->tanggal_laporan }}</td>
                    <td>{{ $row->jenis_kerusakan }}</td>
                    <td>{{ ucfirst($row->tingkat_kerusakan) }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td>{{ ucfirst($row->status_laporan) }}</td>
                    <td>
                        <a href="{{ url('laporan/' . $row->laporan_id . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('laporan/' . $row->laporan_id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
@endsection