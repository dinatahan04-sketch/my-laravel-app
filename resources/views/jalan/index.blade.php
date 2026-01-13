@extends('layouts.dashboard')

@section('content')

    <h2>Jalan</h2>

    <a href="{{ url('jalan/create') }}" class="btn btn-primary mb-3">Tambah Data Jalan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Jalan</th>
                <th>Kecamatan</th>
                <th>Kelurahan</th>
                <th>Panjang Jalan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->nama_jalan }}</td>
                    <td>{{ $row->kecamatan }}</td>
                    <td>{{ $row->kelurahan }}</td>
                    <td>{{ $row->panjang_jalan }}</td>
                    <td>
                        <a href="{{ url('jalan/' . $row->jalan_id . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('jalan/' . $row->jalan_id) }}" method="POST" class="d-inline">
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