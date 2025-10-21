@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detail Buku</div>

                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th width="200">Judul</th>
                            <td>{{ $buku->judul }}</td>
                        </tr>
                        <tr>
                            <th>Pengarang</th>
                            <td>{{ $buku->pengarang }}</td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td>{{ $buku->penerbit }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td>{{ $buku->tahun_terbit }}</td>
                        </tr>
                        <tr>
                            <th>ISBN</th>
                            <td>{{ $buku->isbn }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Halaman</th>
                            <td>{{ $buku->jumlah_halaman }} halaman</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $buku->kategori }}</td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td>{{ $buku->stok }} buku</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $buku->deskripsi ?? '-' }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection