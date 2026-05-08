<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-10">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h3>Daftar Produk</h3>

                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    Tambah
                </a>

            </div>

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Variant</th>
                        <th width="150">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($products as $product)

                        <tr>

                            <td>
                                {{ $product->name }}
                            </td>

                            <td>
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>

                                @if($product->variants->count() > 0)

                                    <ul>

                                        @foreach($product->variants as $var)

                                            <li>
                                                <strong>{{ $var->name }}</strong> <br>

                                                Desc: {{ $var->description }} <br>

                                                Proc: {{ $var->processor }} <br>

                                                RAM: {{ $var->memory }} <br>

                                                Strg: {{ $var->storage }} <br>

                                                Product:
                                                {{ $var->product->name }}

                                                <hr>

                                            </li>

                                        @endforeach

                                    </ul>

                                @else

                                    <span class="text-muted">
                                        Tidak ada variant
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary mb-2">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('products.destroy', $product->id) }}"
                                    onsubmit="return confirm('Yakin hapus?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>