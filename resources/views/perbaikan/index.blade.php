@extends('layouts.dashboard')

@section('content')

    <h2>Perbaikan Jalan</h2>

    <a href="{{ url('perbaikan/create') }}" class="btn btn-primary mb-3">Tambah Perbaikan Jalan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Laporan Kerusakan</th>
                <th>Tanggal Perbaikan</th>
                <th>Metode Perbaikan</th>
                <th>Biaya Perbaikan</th>
                <th>Keterangan</th>
                <th>Status Perbaikan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>
                        {{ $row->laporan->jalan->nama_jalan ?? '-' }} <br>
                        <small>
                            {{ $row->laporan->jenis_kerusakan ?? '-' }} - {{ $row->laporan->tingkat_kerusakan ?? '-' }}
                        </small>
                    </td>
                    <td>{{ $row->tanggal_perbaikan }}</td>
                    <td>{{ $row->metode_perbaikan }}</td>
                    <td>{{ number_format($row->biaya_perbaikan, 2, ',', '.') }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td>{{ ucfirst($row->status_perbaikan) }}</td>
                    <td>
                        <a href="{{ url('perbaikan/' . $row->perbaikan_id . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('perbaikan/' . $row->perbaikan_id) }}" method="POST" class="d-inline">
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