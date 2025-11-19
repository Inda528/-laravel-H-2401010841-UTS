@extends('layout')

@section('title', $product['nama'])

@section('content')

<div class="card">
    <h1>{{ $product['nama'] }}</h1>

    <img src="/images/{{ $product['gambar'] }}" alt="{{ $product['nama'] }}">

    <h3>Harga: Rp {{ number_format($product['harga'], 0, ',', '.') }}</h3>

    <p style="margin-top:10px; font-size:18px; line-height:1.6;">
        {{ $product['detail'] }}
    </p>

    <a href="/products">
        <button style="margin-top:20px; padding:10px; border-radius:8px;">
            Kembali ke Produk
        </button>
    </a>
</div>

@endsection
