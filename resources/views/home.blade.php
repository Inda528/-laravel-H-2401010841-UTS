<!DOCTYPE html>
<html>
<head>
    <title>Home - Toko Kue</title>
</head>
<body>

    <!-- ⭐ HEADER DITAMBAHKAN -->
    <header style="
        background-color: #d53a7bff;
        color: white;
        padding: 25px;
        text-align: center;
        font-size: 28px;
        font-weight: bold;
    ">
        Selamat Datang di Toko Kue Manis
    </header>

    <!-- ⭐ NAVBAR DITAMBAHKAN -->
    <nav style="
    background-color: #ff6f91; 
    padding: 15px 0; 
    text-align: center; 
    display: flex; 
    justify-content: center; 
    gap: 60px; 
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
">
    <a href="/" style="
        color: white; 
        font-weight: bold; 
        text-decoration: none; 
        padding: 8px 16px; 
        border-radius: 5px;
        transition: all 0.3s ease;
    " onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.color='#fff';" 
       onmouseout="this.style.background='transparent'; this.style.color='#fff';">
       Beranda
    </a>

    <a href="/jenis-kue" style="
        color: white; 
        font-weight: bold; 
        text-decoration: none; 
        padding: 8px 16px; 
        border-radius: 5px;
        transition: all 0.3s ease;
    " onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.color='#fff';" 
       onmouseout="this.style.background='transparent'; this.style.color='#fff';">
       Product
    </a>

    <a href="/pesan" style="
        color: white; 
        font-weight: bold; 
        text-decoration: none; 
        padding: 8px 16px; 
        border-radius: 5px;
        transition: all 0.3s ease;
    " onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.color='#fff';" 
       onmouseout="this.style.background='transparent'; this.style.color='#fff';">
       Contact Us
    </a>
</nav>


    <!-- ⭐ WRAPPER UNGU -->
    <div style="background: #9e75fdff; padding: 20px; border-radius: 10px; margin-top: 20px;">

        <h1 style="color:white;">Jenis Kue</h1>

        <!-- ⭐ FLEX RAPI -->
        <div style="
            display: flex; 
            gap: 20px; 
            flex-wrap: wrap; 
            justify-content: center;
        ">
            @foreach ($products as $product)

                <!-- ⭐ CARD PRODUK RAPI -->
                <div style="
                    background: white;
                    padding: 15px;
                    border-radius: 10px;
                    width: 200px;
                    text-align: center;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                ">
                    <img src="{{ $product['gambar'] }}" width="180" style="border-radius: 10px;">

                    <h3 style="margin-top: 10px;">{{ $product['nama'] }}</h3>

                    <!-- Harga -->
                    <p><strong>Rp {{ number_format($product['harga'], 0, ',', '.') }}</strong></p>

                    <!-- 🌸 DESKRIPSI RAPI -->
                    <p style="
                        font-size: 14px; 
                        color: #444;
                        min-height: 60px;
                    ">
                        {{ $product['detail'] }}
                    </p>

                    <a href="/products/{{ $product['id'] }}"
                       style="padding: 8px 12px; background:#ff6f91; color:white; border-radius:5px; text-decoration:none;">
                        Pesan Sekarang
                    </a>
                </div>

            @endforeach
        </div>
<header style="
    background: linear-gradient(135deg, #493ad5ff, #6a5af9, #8f7bff);
    color: white;
    padding: 30px;
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    margin-top: 25px;
    border-radius: 12px;

    box-shadow: 0 6px 15px rgba(191, 194, 26, 0.25);
    letter-spacing: 1px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
">
    © 2025 Toko Kue Manis • Manis Setiap Hari 🍰
</header>

    </div>

</body>
</html>


