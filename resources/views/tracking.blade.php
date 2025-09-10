<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page_title ?? 'Order Tracking' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-secondary: #FFD700;
            --gold-light: #F5E6B3;
            --gold-dark: #996515;
            --black: #212529;
            --white: #FFFFFF;
        }
        
        body {
            background-color: #FAFAFA;
            background-image: linear-gradient(135deg, var(--white) 0%, var(--gold-light) 100%);
            min-height: 100vh;
        }
        
        .luxury-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background-color: var(--white);
            transition: transform 0.3s ease;
        }
        
        .luxury-card:hover {
            transform: translateY(-5px);
        }
        
        .luxury-header {
            background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
            color: var(--white);
            border-bottom: none;
            padding: 1.5rem;
        }
        
        .btn-gold {
            background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
            color: var(--white);
            border: none;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-gold:hover {
            background: linear-gradient(135deg, var(--gold-dark) 0%, var(--gold-primary) 100%);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-outline-gold {
            border: 2px solid var(--gold-primary);
            color: var(--gold-primary);
            background: transparent;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-gold:hover {
            background: var(--gold-primary);
            color: var(--white);
        }
        
        .tracking-status {
            position: relative;
            padding-left: 50px;
            margin-bottom: 30px;
        }
        
        .tracking-status:before {
            content: '';
            position: absolute;
            left: 18px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, var(--gold-primary), var(--gold-secondary));
        }
        
        .tracking-step {
            position: relative;
            margin-bottom: 15px;
        }
        
        .tracking-step:last-child {
            margin-bottom: 0;
        }
        
        .tracking-step .tracking-icon {
            position: absolute;
            left: 0;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            background: var(--gold-light);
            color: var(--gold-dark);
            border: 3px solid var(--gold-primary);
        }
        
        .tracking-step.active .tracking-icon {
            background: var(--gold-primary);
            color: var(--white);
            border-color: var(--gold-dark);
        }
        
        .tracking-step.completed .tracking-icon {
            background: var(--gold-dark);
            color: var(--white);
            border-color: var(--gold-primary);
        }
        
        .tracking-step .tracking-text {
            padding-left: 50px;
            min-height: 40px;
        }
        
        .product-img {
            max-width: 80px;
            max-height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--gold-light);
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }
        
        .timeline-item {
            border-left: 3px solid var(--gold-primary);
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .timeline-item:before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: var(--gold-primary);
        }
        
        .form-control:focus {
            border-color: var(--gold-primary);
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
        }
        
        .back-to-home {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 99;
        }
        
        .customer-note {
            background-color: var(--gold-light);
            border-left: 4px solid var(--gold-primary);
            padding: 1rem;
            border-radius: 0 8px 8px 0;
            margin-bottom: 2rem;
        }
        
        .note-icon {
            color: var(--gold-dark);
            font-size: 1.5rem;
            margin-right: 1rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="luxury-card mb-5">
                    <div class="luxury-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0"><i class="fas fa-truck me-2"></i> Order Tracking</h2>
                            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-home me-1"></i> Back to Home
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="GET" action="{{ route('track.order') }}" class="mb-4">
                            <div class="input-group">
                                <input type="text" class="form-control form-control-lg" 
                                       name="tracking_number" placeholder="Enter your tracking number" 
                                       value="{{ old('tracking_number', $tracking_number) }}" required>
                                <button class="btn btn-gold" type="submit">
                                    <i class="fas fa-search me-2"></i> Track Order
                                </button>
                            </div>
                        </form>

                        @if (!empty($error))
                            <div class="alert alert-danger">{{ $error }}</div>
                        @elseif ($order)
                            <div class="alert alert-warning border-0 bg-var(--gold-light) text-dark">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Order #{{ htmlspecialchars($order->order_number) }}</strong> - 
                                        Status: <span class="status-badge bg-{{ 
                                            $order->status == 'completed' ? 'success' : 
                                            ($order->status == 'processing' ? 'warning text-dark' : 
                                            ($order->status == 'cancelled' ? 'danger' : 'secondary'))
                                        }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    <small class="text-muted">Placed on {{ $order->created_at->format('M j, Y') }}</small>
                                </div>
                            </div>

                            <!-- Customer Note -->
                            @if (!empty($order->note))
                            <div class="customer-note d-flex align-items-start mb-4">
                                <div class="note-icon">
                                    <i class="fas fa-sticky-note"></i>
                                </div>
                                <div>
                                    <h5 class="text-gold-dark mb-2">Info Note</h5>
                                    <p class="mb-0">{!! nl2br(htmlspecialchars($order->note)) !!}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Order Status Timeline -->
                            <div class="tracking-status mb-5">
                                <div class="tracking-step {{ $order->status == 'pending' ? 'active' : 'completed' }}">
                                    <span class="tracking-icon">
                                        <i class="fas fa-receipt"></i>
                                    </span>
                                    <div class="tracking-text">
                                        <h5 class="text-gold">Order Placed</h5>
                                        <p class="text-muted">{{ $order->created_at->format('M j, Y g:i A') }}</p>
                                    </div>
                                </div>
                                
                                <div class="tracking-step {{ $order->status == 'processing' ? 'active' : ($order->status == 'completed' || $order->status == 'shipped' ? 'completed' : '') }}">
                                    <span class="tracking-icon">
                                        <i class="fas fa-cog"></i>
                                    </span>
                                    <div class="tracking-text">
                                        <h5 class="text-gold">Processing</h5>
                                        @if ($order->status == 'processing' || $order->status == 'completed' || $order->status == 'shipped')
                                            <p class="text-muted">Your order is being prepared</p>
                                        @endif
                                    </div>
                                </div>
                                
                                @if (!empty($order->tracking_number))
                                <div class="tracking-step {{ $order->status == 'shipped' ? 'active' : ($order->status == 'completed' ? 'completed' : '') }}">
                                    <span class="tracking-icon">
                                        <i class="fas fa-shipping-fast"></i>
                                    </span>
                                    <div class="tracking-text">
                                        <h5 class="text-gold">Shipped</h5>
                                        @if ($order->status == 'shipped' || $order->status == 'completed')
                                            <p class="text-muted">Tracking #: {{ htmlspecialchars($order->tracking_number) }}</p>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <div class="tracking-step {{ $order->status == 'completed' ? 'completed' : '' }}">
                                    <span class="tracking-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                    <div class="tracking-text">
                                        <h5 class="text-gold">Delivered</h5>
                                        @if ($order->status == 'completed')
                                            <p class="text-muted">Your order has been delivered</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Order Details -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="luxury-card h-100">
                                        <div class="luxury-header">
                                            <h5 class="mb-0"><i class="fas fa-user me-2"></i> Customer Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <address class="mb-0">
                                                <strong>{{ htmlspecialchars($order->first_name . ' ' . $order->last_name) }}</strong><br>
                                                <i class="fas fa-envelope text-gold me-2"></i> {{ htmlspecialchars($order->email) }}<br>
                                                <i class="fas fa-phone text-gold me-2"></i> {{ htmlspecialchars($order->phone) }}<br>
                                            </address>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="luxury-card h-100">
                                        <div class="luxury-header">
                                            <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i> Shipping Address</h5>
                                        </div>
                                        <div class="card-body">
                                            <address class="mb-0">
                                                {{ htmlspecialchars($order->address) }}<br>
                                                @if(!empty($order->address2)){{ htmlspecialchars($order->address2) }}<br>@endif
                                                {{ htmlspecialchars($order->city . ', ' . $order->state . ' ' . $order->postcode) }}<br>
                                            </address>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="luxury-card mb-4">
                                <div class="luxury-header">
                                    <h5 class="mb-0"><i class="fas fa-boxes me-2"></i> Order Items</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead style="background: linear-gradient(135deg, var(--gold-light) 0%, var(--white) 100%);">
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
                                                @foreach ($order_items as $item)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if(!empty($item->product->image))
                                                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                                     alt="{{ htmlspecialchars($item->product_name) }}" 
                                                                     class="product-img me-3">
                                                            @else
                                                                <img src="https://placehold.co/60x60/cccccc/333333?text=No+Image" 
                                                                     alt="No Image" 
                                                                     class="product-img me-3">
                                                            @endif
                                                            <div>
                                                                <h6 class="mb-1">{{ htmlspecialchars($item->product_name) }}</h6>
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
                                            <tfoot style="background: linear-gradient(135deg, var(--gold-light) 0%, var(--white) 100%);">
                                                <tr>
                                                    <th colspan="5" class="text-end">Subtotal:</th>
                                                    <th class="text-end">${{ number_format($order->subtotal, 2) }}</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="5" class="text-end">Shipping:</th>
                                                    <th class="text-end">${{ number_format($order->total - $order->subtotal, 2) }}</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="5" class="text-end">Total:</th>
                                                    <th class="text-end">${{ number_format($order->total, 2) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Order History -->
                            @if ($order_logs->isNotEmpty())
                            <div class="luxury-card">
                                <div class="luxury-header">
                                    <h5 class="mb-0"><i class="fas fa-history me-2"></i> Order History</h5>
                                </div>
                                <div class="card-body">
                                    <div class="timeline">
                                        @foreach ($order_logs as $log)
                                        <div class="timeline-item mb-3">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-gold-light rounded-circle p-2 text-center" style="width: 40px; height: 40px; line-height: 26px;">
                                                        <i class="fas fa-{{ 
                                                            $log->action == 'status_update' ? 'sync-alt text-gold' : 
                                                            ($log->action == 'note_added' ? 'sticky-note text-gold' : 'info-circle text-gold')
                                                        }}"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1 text-gold">
                                                        {{ htmlspecialchars(ucfirst(str_replace('_', ' ', $log->action))) }}
                                                    </h6>
                                                    <p class="mb-1">{{ htmlspecialchars($log->details ?? 'No details provided') }}</p>
                                                    <small class="text-muted">{{ $log->created_at->format('M j, Y g:i A') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Home Button -->
    <a href="{{ route('home') }}" class="btn btn-gold back-to-home">
        <i class="fas fa-home me-1"></i> Back to Home
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
