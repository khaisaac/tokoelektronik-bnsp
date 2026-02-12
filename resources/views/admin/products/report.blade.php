<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Produk - Toko Elektronik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background: #fff; }
        .report-header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #4e73df; padding-bottom: 15px; }
        .report-header h1 { color: #4e73df; font-weight: 800; }
        .product-thumb { width: 80px; height: 55px; object-fit: cover; border-radius: 4px; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <!-- Tombol aksi -->
        <div class="d-flex justify-content-between mb-3 no-print">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print me-1"></i> Cetak / Print PDF
            </button>
        </div>

        <!-- Report Header -->
        <div class="report-header">
            <h1><i class="fas fa-store me-2"></i>TOKO ELEKTRONIK</h1>
            <p class="text-muted mb-0">Laporan Data Produk</p>
            <small class="text-muted">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</small>
        </div>

        <!-- Table -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="40">#</th>
                    <th width="110">Thumbnail</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($product->thumbnail)
                            <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->produk }}" class="product-thumb">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $product->produk }}</td>
                    <td>{{ $product->kategori }}</td>
                    <td>Rp. {{ number_format($product->harga, 0, ',', '') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="4" class="text-end">Total Nilai:</td>
                    <td>Rp. {{ number_format($products->sum('harga'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-4 text-end">
            <p class="mb-0">Mengetahui,</p>
            <br><br><br>
            <p class="fw-bold mb-0">Admin Toko Elektronik</p>
        </div>
    </div>
</body>
</html>
