@extends('layout.admin')
@section('content')


<div class="content">
    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-globe2 small me-2"></i> Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">PCLUXE</li>
            </ol>
        </nav>
    </div>
    <!-- SweetAlert2 Notifications for validation errors -->
    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validation Error!',
            html: `
                        <ul class="text-start list-unstyled">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
            toast: true,
            position: 'top-end',
            timer: 5000,
            showConfirmButton: false
        });
    </script>
    @endif
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Use PUT method for update -->

                <div class="mb-3">
                    <label for="product_id" class="form-label">Product ID</label>
                    <input type="text" class="form-control" id="product_id" name="product_id" value="{{ old('product_id', $product->product_id) }}" readonly>
                    <small class="form-text text-muted">Product ID cannot be changed.</small>
                </div>

                <div class="mb-3">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" class="form-control @error('product_name') is-invalid @enderror" id="product_name" name="product_name" value="{{ old('product_name', $product->product_name) }}" required>
                    @error('product_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="">Select Category</option>
                            @foreach (['T-shirt', 'crop-top', 'Hoodie', 'socks', 'cap', 'others'] as $category)
                            <option value="{{ $category }}" {{ (old('category', $product->category) == $category) ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('-', ' ', $category)) }}
                            </option>
                            @endforeach
                        </select>
                        @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="size" class="form-label">Size</label>
                        <select class="form-select @error('size') is-invalid @enderror" id="size" name="size" >
                            <option value="">Select Size</option>
                            @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size)
                            <option value="{{ $size }}" {{ (old('size', $product->size) == $size) ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                            @endforeach
                        </select>
                        @error('size')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                        @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="in-stock" {{ (old('status', $product->status) == 'in-stock') ? 'selected' : '' }}>In Stock</option>
                            <option value="outof-stock" {{ (old('status', $product->status) == 'outof-stock') ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" >
                        <option value="">Select Type</option>
                        <option value="latest update" {{ (old('type', $product->type) == 'latest update') ? 'selected' : '' }}>Latest Update</option>
                        <option value="top product" {{ (old('type', $product->type) == 'top product') ? 'selected' : '' }}>Top Product</option>
                    </select>
                    @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label">Product Image</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Max 2MB. JPG, PNG, GIF, SVG. Leave blank to keep current image.</small>
                    @if ($product->image)
                    <div class="mt-2">
                        <p>Current Image:</p>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" class="product-image-preview">
                    </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>


@endsection()