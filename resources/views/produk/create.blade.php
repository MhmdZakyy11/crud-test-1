@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
            <div class="card">
                <div class="card-header bg bg-primary text-white">
                    <h5>Tambah Produk</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="/produk" method="post">
                        @csrf

                        <div class="mb-3">
                          <label for="NamaProduk" class="form-label">Nama Produk</label>  
                          <input type="text" name="NamaProduk" class="form-control" id="NamaProduk" required>
                        </div>
                        <div class="mb-3">
                          <label for="HargaProduk" class="form-label">Harga Produk</label>  
                          <input type="number" name="HargaProduk" class="form-control" id="HargaProduk" required>
                        </div>
                        <div class="mb-3">
                          <label for="StokProduk" class="form-label">Stok Produk</label>  
                          <input type="number" name="StokProduk" class="form-control" id="StokProduk" required>
                        </div>
                        <div class="mb-3">
                          <label for="KategoriId" class="form-label">Kategori</label>  
                          <select name="KategoriId" id="KategoriId" class="form-select @error('KategoriId') is-Invalid  @enderror" required>
                            <option value="">--Pilih Kategori--</option>
                            @foreach ($kategories as $kategori)
                            <option value="{{ $kategori->KategoriId }}" {{ old('KategoriId') == $kategori->KategoriId ? 'selected' : '' }}>{{$kategori->NamaKategori}}</option>
                            @endforeach
                          </select>
                          @error('KategoriId')
                              <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="/produk" class="btn btn-secondary ">Kembali</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection