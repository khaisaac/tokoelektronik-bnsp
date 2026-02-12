@extends('layouts.admin')

@section('title', 'Produk - SB Admin 2')

@section('content')
    <!-- Product Card -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    Tambah Produk
                </a>
                <a href="{{ route('products.report') }}" class="btn btn-primary">
                    <i class="fas fa-download fa-sm text-white-50 me-1"></i> Generate Report
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="text-secondary">#</th>
                            <th width="15%" class="text-secondary">Thumbnail</th>
                            <th class="text-secondary">Produk</th>
                            <th class="text-secondary">Kategori</th>
                            <th class="text-secondary">Harga</th>
                            <th width="15%" class="text-secondary">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                        <tr>
                            <td>{{ $products->firstItem() + $index }}</td>
                            <td>
                                @if($product->thumbnail)
                                    <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->produk }}" class="product-thumb">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width:100px;height:70px;">
                                        <i class="fas fa-image text-muted fa-2x"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $product->produk }}</td>
                            <td>{{ $product->kategori }}</td>
                            <td>Rp. {{ number_format($product->harga, 0, ',', '') }}</td>
                            <td>
                                <a href="{{ route('products.edit', $product) }}" class="text-decoration-none fw-bold" style="color: #4e73df;">Edit</a>
                                <span class="text-muted mx-1">|</span>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link p-0 m-0 text-decoration-none fw-bold" style="color: #4e73df;">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada produk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $products->appends(['search' => $search])->links() }}
            </div>
        </div>
    </div>
@endsection
