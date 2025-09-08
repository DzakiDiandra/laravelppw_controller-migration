@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <h2 class="section-title">Produk Terbaru</h2>
    <div class="row">
        <!-- dummy statis -->
        <div class="col-md-4">
            <div class="card product-card">
                <img src="{{ asset('produk1.jpg') }}" class="card-img-top product-img" alt="Produk 1">
                <div class="card-body">
                    <h5 class="card-title">Produk 1</h5>
                    <p class="card-text">Rp 500.000</p>
                    <a href="#" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card product-card">
                <img src="{{ asset('produk2.jpg') }}" class="card-img-top product-img" alt="Produk 2">
                <div class="card-body">
                    <h5 class="card-title">Produk 2</h5>
                    <p class="card-text">Rp 750.000</p>
                    <a href="#" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card product-card">
                <img src="{{ asset('produk3.jpg') }}" class="card-img-top product-img" alt="Produk 3">
                <div class="card-body">
                    <h5 class="card-title">Produk 3</h5>
                    <p class="card-text">Rp 1.000.000</p>
                    <a href="#" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
@endsection
