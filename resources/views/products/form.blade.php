<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form {{ $title }} Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-8">

            <h4 class="mb-4">
                Form {{ $title }} Produk
            </h4>

            <form class="border p-4 rounded" method="POST" action="{{ $route }}">

                @csrf

                @if($method === 'PUT')
                    @method('PUT')
                @endif

                {{-- Nama Produk --}}
                <div class="mb-3">

                    <label for="name" class="form-label">
                        Nama Produk
                    </label>

                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $product->name) }}">

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Harga --}}
                <div class="mb-4">

                    <label for="price" class="form-label">
                        Harga
                    </label>

                    <input type="number" name="price" id="price"
                        class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price', $product->price) }}">

                    @error('price')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <hr>

                <h5 class="mb-3">
                    Data Variant
                </h5>

                {{-- Variant Name --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nama Variant
                    </label>

                    <input type="text" name="variant_name" class="form-control" placeholder="Contoh: Gaming Edition">

                </div>

                {{-- Description --}}
                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Deskripsi variant"></textarea>

                </div>

                {{-- Processor --}}
                <div class="mb-3">

                    <label class="form-label">
                        Processor
                    </label>

                    <input type="text" name="processor" class="form-control" placeholder="Contoh: Intel i7">

                </div>

                {{-- Memory --}}
                <div class="mb-3">

                    <label class="form-label">
                        Memory
                    </label>

                    <input type="text" name="memory" class="form-control" placeholder="Contoh: 16GB">

                </div>

                {{-- Storage --}}
                <div class="mb-4">

                    <label class="form-label">
                        Storage
                    </label>

                    <input type="text" name="storage" class="form-control" placeholder="Contoh: 1TB SSD">

                </div>

                <div class="text-center">

                    <button type="submit" class="btn btn-success px-4">
                        Simpan
                    </button>

                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>