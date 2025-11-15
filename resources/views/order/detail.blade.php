<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKD Coffee - Contact Us</title>
    <meta name="description" content="Contact SKD Coffee for reservations, inquiries, or feedback. Visit our cafe or reach us through phone, email, or social media.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
<div class="max-w-2xl mx-auto mt-10 bg-white shadow-md p-6 rounded-lg">
        <h2 class="text-xl font-bold mb-4">Detail Pemesanan #{{ $pemesanan->id }}</h2>

        <p><strong>Nama:</strong> {{ $pemesanan->nama_pemesan }}</p>
        <p><strong>No HP:</strong> {{ $pemesanan->no_hp }}</p>
        <p><strong>Waktu Ambil:</strong> {{ $pemesanan->waktu_ambil }}</p>
        <p><strong>Status:</strong> {{ ucfirst($pemesanan->status) }}</p>

        <h3 class="mt-4 font-semibold">Item Pesanan:</h3>
        <ul class="list-disc ml-6">
            @foreach ($pemesanan->details as $detail)
                <li>{{ $detail->menu->name }} x{{ $detail->jumlah }} - Rp {{ number_format($detail->harga, 0, ',', '.') }}</li>
            @endforeach
        </ul>

        <p class="mt-4 font-bold">Total: Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</p>
    </div>
</body>
</html>