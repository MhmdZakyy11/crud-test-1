@extends('layouts.app')

@section('content')
@include('includes.navbar')

    <div class="container">
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Produk</h5>
                <a href="/produk/create" class="btn btn-primary btn-sm">Tambah Produk</a>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
    
                <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga Produk</th>
                                <th>Stok Produk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produks as $produk)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$produk->NamaProduk}}</td>
                                    <td>{{$produk->HargaProduk}}</td>
                                    <td>{{$produk->StokProduk}}</td>
                                    <td>
                                        <span class="badge bg bg-primary">{{$produk->kategories->NamaKategori}}</span>
                                    </td>
                                    <td> 
                                        <a href="/produk/{{ $produk->ProdukId }}/edit" class="btn btn-warning btn-sm">edit</a>
                                        <form action="/produk/{{ $produk->ProdukId }}" method="post" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin Mau Hapus?')">hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Data produk tidak tersedia</td>
                                </tr>
                            @endforelse
                        </tbody>
                </table>
                    {{ $produks->links() }}
            </div>
        </div>

    </div>
@endsection