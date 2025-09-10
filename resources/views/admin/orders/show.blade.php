@extends('layout.admin')

@section('title', 'Order Details - ' . $order->order_number)


@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Order #{{ htmlspecialchars($order->order_number) }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0 gap-2">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download"></i> Export
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="window.print(); return false;">Print</a></li>
                {{-- For PDF generation, you would typically need a server-side library (e.g., Dompdf, Snappy)
                     and a dedicated route/controller method to generate the PDF.
                     Example: <li><a class="dropdown-item" href="{{ route('admin.orders.generate_pdf', $order->id) }}" target="_blank">PDF</a></li>
                     Make sure to implement the 'generate_pdf' route and method in your controller.
                --}}
                <li><a class="dropdown-item" href="#">PDF (Requires Backend Setup)</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Order Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <h6 class="card-title text-muted">Order Status</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-{{
                        $order->status == 'completed' ? 'success' :
                        ($order->status == 'processing' ? 'primary' :
                        ($order->status == 'cancelled' ? 'danger' : 'warning'))
                    }} fs-6">
                        {{ ucfirst($order->status) }}
                    </span>
                    <small class="text-muted">{{ $order->created_at->format('M j, Y g:i A') }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <h6 class="card-title text-muted">Payment Method</h6>
                <p class="mb-0">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p>
                @if($order->payment_method == 'paystack' && !empty($order->payment_reference))
                    <small class="text-muted">Ref: {{ htmlspecialchars($order->payment_reference) }}</small>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-info">
            <div class="card-body">
                <h6 class="card-title text-muted">Order Total</h6>
                <h4 class="mb-0">${{ number_format($order->total, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Customer and Order Info -->
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6>{{ htmlspecialchars($order->first_name . ' ' . $order->last_name) }}</h6>
                    <p class="mb-1"><i class="fas fa-envelope me-2"></i> {{ htmlspecialchars($order->email) }}</p>
                    <p class="mb-1"><i class="fas fa-phone me-2"></i> {{ htmlspecialchars($order->phone) }}</p>
                </div>
                <div class="border-top pt-3">
                    <h6>Shipping Address</h6>
                    <address>
                        {{ htmlspecialchars($order->address) }}<br>
                        @if(!empty($order->address2)){{ htmlspecialchars($order->address2) }}<br>@endif
                        {{ htmlspecialchars($order->city . ', ' . $order->state . ' ' . $order->postcode) }}<br>
                    </address>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Order Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Order Number</th>
                                <td>{{ htmlspecialchars($order->order_number) }}</td>
                            </tr>
                            <tr>
                                <th>Order Date</th>
                                <td>{{ $order->created_at->format('F j, Y g:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Tracking Number</th>
                                <td>
                                    @if(!empty($order->tracking_number))
                                        {{ htmlspecialchars($order->tracking_number) }}
                                    @else
                                        <span class="text-muted">Not assigned</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Customer Note</th>
                                <td>
                                    @if(!empty($order->note))
                                        {!! nl2br(htmlspecialchars($order->note)) !!}
                                    @else
                                        <span class="text-muted">No note</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="card mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Order Items</h5>
        <span class="badge bg-primary">{{ count($order->orderItems) }} items</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Code</th>
                        <th>Size</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if(!empty($item->product->image))
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ htmlspecialchars($item->product_name) }}" width="60" class="me-3 rounded">
                                @else
                                    <img src="https://placehold.co/60x60/cccccc/333333?text=No+Image" alt="No Image" width="60" class="me-3 rounded">
                                @endif
                                <div>
                                    <h6 class="mb-1">{{ htmlspecialchars($item->product_name) }}</h6>
                                    <small class="text-muted">SKU: {{ htmlspecialchars($item->product->product_id ?? 'N/A') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ htmlspecialchars($item->product->product_id ?? 'N/A') }}</td>
                        <td>{{ htmlspecialchars($item->size) }}</td>
                        <td class="text-end">${{ number_format($item->price, 2) }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="5" class="text-end">Subtotal:</th>
                        <th class="text-end">${{ number_format($subtotal, 2) }}</th>
                    </tr>
                    @if($order->total != $subtotal)
                    <tr>
                        <th colspan="5" class="text-end">Shipping:</th>
                        <th class="text-end">${{ number_format($order->total - $subtotal, 2) }}</th>
                    </tr>
                    @endif
                    <tr>
                        <th colspan="5" class="text-end">Total:</th>
                        <th class="text-end">${{ number_format($order->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Order Actions -->
<div class="row">
    <div class="col-md-6 mb-4"> {{-- Added mb-4 for spacing --}}
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Update Order Status</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update_status', $order->id) }}" method="post" class="row g-3">
                    @csrf
                    <div class="col-md-8">
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4"> {{-- Added mb-4 for spacing --}}
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Shipping Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update_shipping', $order->id) }}" method="post" class="row g-3">
                    @csrf
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="tracking_number"
                               placeholder="Tracking number" value="{{ old('tracking_number', $order->tracking_number) }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-secondary w-100">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- New card for Customer Note --}}
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Customer Note (for Internal Use)</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update_note', $order->id) }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="admin_note" class="form-label">Add/Edit Note</label>
                        <textarea class="form-control" id="admin_note" name="note" rows="3" placeholder="Add any internal notes about this order...">{{ old('note', $order->note) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-info">Save Note</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

