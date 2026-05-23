<x-app-layout>
    <div class="container mt-5">
        <h1>Daftar Produk</h1>

        @if($products->isEmpty())
            <p>Tidak ada produk yang tersedia saat ini.</p>
        @else
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->kode_barang }}</td>
                            <td>{{ $product->name_barang }}</td>
                            <td>{{ $product->satuan }}</td>
                            <td>Rp {{ number_format($product->harga, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>
