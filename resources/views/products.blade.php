@extends('layout')

@section('title', 'Daftar Produk')

@section('content')
<h2>Semua Produk</h2>

@foreach ($products as $p)
<div class="card">
    <h3>{{ $p['nama'] }}</h3>

    <img src="/images/{{ $p['gambar'] }}" alt="{{ $p['nama'] }}">

    <p><strong>Harga:</strong> Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>

    <p>{{ $p['detail'] }}</p>

    <a href="/products/{{ $p['id'] }}">
        <button style="padding: 10px; border-radius: 8px;">Detail</button>
    </a>
</div>
@endforeach

@endsection
