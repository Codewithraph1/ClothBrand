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
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" class="form-control @error('product_name') is-invalid @enderror" id="product_name" name="product_name" value="{{ old('product_name') }}" required>
                    @error('product_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="T-shirt" {{ old('category') == 'T-shirt' ? 'selected' : '' }}>T-shirt</option>
                            <option value="crop-top" {{ old('category') == 'crop-top' ? 'selected' : '' }}>Crop Top</option>
                            <option value="Hoodie" {{ old('category') == 'Hoodie' ? 'selected' : '' }}>Hoodie</option>
                            <option value="socks" {{ old('category') == 'socks' ? 'selected' : '' }}>Socks</option>
                            <option value="cap" {{ old('category') == 'cap' ? 'selected' : '' }}>Cap</option>
                            <option value="others" {{ old('category') == 'others' ? 'selected' : '' }}>Others</option>
                        </select>
                        @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="size" class="form-label">Size</label>
                        <select class="form-select @error('size') is-invalid @enderror" id="size" name="size" >
                            <option value="">Select Size</option>
                            <option value="S" {{ old('size') == 'S' ? 'selected' : '' }}>S</option>
                            <option value="M" {{ old('size') == 'M' ? 'selected' : '' }}>M</option>
                            <option value="L" {{ old('size') == 'L' ? 'selected' : '' }}>L</option>
                            <option value="XL" {{ old('size') == 'XL' ? 'selected' : '' }}>XL</option>
                            <option value="XXL" {{ old('size') == 'XXL' ? 'selected' : '' }}>XXL</option>
                        </select>
                        @error('size')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" required>
                        @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="in-stock" {{ old('status') == 'in-stock' ? 'selected' : '' }}>In Stock</option>
                            <option value="outof-stock" {{ old('status') == 'outof-stock' ? 'selected' : '' }}>Out of Stock</option>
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
                        <option value="latest update" {{ old('type') == 'latest update' ? 'selected' : '' }}>Latest Update</option>
                        <option value="top product" {{ old('type') == 'top product' ? 'selected' : '' }}>Top Product</option>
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
                    <small class="text-muted">Max 2MB. JPG, PNG, GIF, SVG.</small>
                </div>

                <button type="submit" class="btn btn-primary">Create Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>


@endsection()