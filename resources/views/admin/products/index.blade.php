@extends('layout.admin')
@section('content')


<div class="content">
    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">
                        <i class="bi bi-globe2 small me-2"></i> Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Products</li>
            </ol>
        </nav>
    </div>
    <!-- SweetAlert2 Notifications -->
    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '{{ session('
            success ') }}',
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    @endif

    @if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: '{{ session('
            error ') }}',
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex gap-4 align-items-center">
                        <div class="d-none d-md-flex">All Products</div>
                        <div class="d-md-flex gap-4 align-items-center">
                            <form class="mb-3 mb-md-0" method="get">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <select class="form-select">
                                            <option value="desc">Newest First</option>
                                            <option value="asc">Oldest First</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <select class="form-select">
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                            <option value="30">30</option>
                                            <option value="40">40</option>
                                            <option value="50">50</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="dropdown ms-auto">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary dropdown-toggle"><i class="bi bi-plus-circle me-2"></i> Add New Product</a>

                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive" tabindex="1" style="overflow: hidden; outline: none;">
                 @if ($products->isEmpty())
                    <div class="alert alert-info text-center" role="alert">
                        No products found. Click "Add New Product" to get started!
                    </div>
                    @else
                <table class="table table-custom table-lg mb-0" id="products">
                   
                    <thead>
                        <tr>
                            <th>
                                <input class="form-check-input select-all" type="checkbox" data-select-all-target="#products" id="defaultCheck1">
                            </th>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Image</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Type</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                          @foreach ($products as $product)
                            <tr>
                                <td>
                                    <input class="form-check-input" type="checkbox">
                                </td>
                                <td>
                                    {{ $product->product_id }}
                                </td>
                                <td>
                                    <a href="#">{{ $product->product_name }}</a>
                                </td>
                                <td>
                                @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" class="rounded" width="40">
                                    @else
                                        <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-success">${{ number_format($product->price, 2) }}</span>
                                </td>
                                <td>{{ $product->category }}</td>
                                <td><span class="badge {{ $product->status == 'in-stock' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $product->type == 'latest update' ? 'bg-info' : 'bg-warning' }}">
                                         {{ ucfirst($product->type) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex">
                                        <div class="dropdown ms-auto">
                                            <a href="#" data-bs-toggle="dropdown" class="btn btn-floating" aria-haspopup="true" aria-expanded="false">
                                                <i class="bi bi-three-dots"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end" style="margin: 0px;">
                                                <a href="{{ route('admin.products.edit', $product->id) }}" class="dropdown-item">Edit</a>
                                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
            <nav class="mt-4" aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    <li class="page-item ">
                        <a class="page-link" href="" aria-label="Previous">
                            <span aria-hidden="true">«</span>
                        </a>
                    </li>
                    
                    <li class="page-item ">
                        <a class="page-link" href="" aria-label="Next">
                            <span aria-hidden="true">»</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<script>
        // SweetAlert for delete confirmation
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                })
            });
        });
    </script>

@endsection()