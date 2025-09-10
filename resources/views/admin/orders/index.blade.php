@extends('layout.admin')

@section('title', 'Orders List')

@section('content')
<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-globe2 small me-2"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Orders</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex gap-4 align-items-center">
                    <div class="d-none d-md-flex">All Orders</div>
                    <div class="d-md-flex gap-4 align-items-center">
                        <form class="mb-3 mb-md-0" method="get" action="{{ route('admin.orders.index') }}">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <select class="form-select" name="sort" onchange="this.form.submit()">
                                        <option value="desc" {{ $sort == 'desc' ? 'selected' : '' }}>Newest First</option>
                                        <option value="asc" {{ $sort == 'asc' ? 'selected' : '' }}>Oldest First</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select class="form-select" name="per_page" onchange="this.form.submit()">
                                        <option value="10" {{ $items_per_page == 10 ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ $items_per_page == 20 ? 'selected' : '' }}>20</option>
                                        <option value="30" {{ $items_per_page == 30 ? 'selected' : '' }}>30</option>
                                        <option value="40" {{ $items_per_page == 40 ? 'selected' : '' }}>40</option>
                                        <option value="50" {{ $items_per_page == 50 ? 'selected' : '' }}>50</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="dropdown ms-auto">
                        <a href="#" data-bs-toggle="dropdown" class="btn btn-primary dropdown-toggle" aria-haspopup="true" aria-expanded="false">Actions</a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item">Export CSV</a>
                            <a href="#" class="dropdown-item">Print Orders</a>
                            <a href="#" class="dropdown-item">Bulk Actions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive" tabindex="1" style="overflow: hidden; outline: none;">
            <table class="table table-custom table-lg mb-0" id="products">
                <thead>
                    <tr>
                        <th>
                            <input class="form-check-input select-all" type="checkbox" data-select-all-target="#products" id="defaultCheck1">
                        </th>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>
                            <input class="form-check-input" type="checkbox">
                        </td>
                        <td>
                            {{ htmlspecialchars($order->order_number) }}
                        </td>
                        <td>
                            {{ htmlspecialchars($order->first_name . ' ' . $order->last_name) }}
                        </td>
                        <td>
                            {{ $order->created_at->format('M j, Y') }}
                        </td>
                        <td>
                            <span class="text-success">${{ number_format($order->total, 2) }}</span>
                        </td>
                        <td>{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</td>
                        <td>
                            <span class="badge bg-{{
                                $order->status == 'completed' ? 'success' :
                                ($order->status == 'processing' ? 'primary' :
                                ($order->status == 'cancelled' ? 'danger' : 'warning'))
                            }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex">
                                <div class="dropdown ms-auto">
                                    <a href="#" data-bs-toggle="dropdown" class="btn btn-floating" aria-haspopup="true" aria-expanded="false">
                                        <i class="bi bi-three-dots"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" style="margin: 0px;">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="dropdown-item">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editOrderModal{{ $order->id }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        {{-- Delete functionality --}}
                                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event);">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Order Modal (for status and tracking) - You might want a dedicated page for more complex edits -->
                    <div class="modal fade" id="editOrderModal{{ $order->id }}" tabindex="-1" aria-labelledby="editOrderModalLabel{{ $order->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editOrderModalLabel{{ $order->id }}">Edit Order #{{ $order->order_number }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="post" class="mb-3">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="status-{{ $order->id }}" class="form-label">Update Status</label>
                                            <select name="status" id="status-{{ $order->id }}" class="form-select">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                    </form>

                                    <form action="{{ route('admin.orders.update_shipping', $order->id) }}" method="post">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="tracking-{{ $order->id }}" class="form-label">Tracking Number</label>
                                            <input type="text" class="form-control" name="tracking_number" id="tracking-{{ $order->id }}" placeholder="Enter tracking number" value="{{ old('tracking_number', $order->tracking_number) }}">
                                        </div>
                                        <button type="submit" class="btn btn-secondary">Update Tracking</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <nav class="mt-4" aria-label="Page navigation example">
            {{ $orders->links('pagination::bootstrap-5') }} {{-- Use Bootstrap 5 pagination styling --}}
        </nav>
    </div>
</div>
@push('scripts')
<script>
    function confirmDelete(event) {
        event.preventDefault(); // Prevent the default form submission

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit(); // Submit the form if confirmed
            }
        });
    }
</script>
@endpush
@endsection
