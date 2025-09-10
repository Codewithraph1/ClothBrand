@extends('layout.front')

@section('title', 'Order Confirmation')

@section('content')
<main>
    <section class="order-success-area pt-100 pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="order-success-content text-center">
                        <i class="fas fa-check-circle text-success mb-4" style="font-size: 80px;"></i>
                        <h2>Thank You for Your Order!</h2>
                        <p class="lead">Your order **#{{ htmlspecialchars($order->order_number) }}** has been placed successfully.</p>
                        <p>We've sent a confirmation email to **{{ htmlspecialchars($order->email) }}** with your order details.</p>

                        <div class="order-details-summary mt-5">
                            <h4>Order Summary</h4>
                            <ul class="list-group list-group-flush mb-4">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Order Number:
                                    <span>{{ htmlspecialchars($order->order_number) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Order Date:
                                    <span>{{ $order->created_at->format('F d, Y H:i A') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Payment Method:
                                    <span>{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Order Status:
                                    <span>{{ ucwords($order->status) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center font-weight-bold">
                                    Total:
                                    <span class="text-success">${{ number_format($order->total, 2) }}</span>
                                </li>
                            </ul>

                            <h4>Shipping Address</h4>
                            <address class="mb-4">
                                {{ htmlspecialchars($order->first_name) }} {{ htmlspecialchars($order->last_name) }}<br>
                                {{ htmlspecialchars($order->address) }}<br>
                                @if($order->address2){{ htmlspecialchars($order->address2) }}<br>@endif
                                {{ htmlspecialchars($order->city) }}, {{ htmlspecialchars($order->state) }} {{ htmlspecialchars($order->postcode) }}<br>
                                Phone: {{ htmlspecialchars($order->phone) }}<br>
                                Email: {{ htmlspecialchars($order->email) }}
                            </address>

                            <h4>Items Ordered</h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Size</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>{{ htmlspecialchars($item->product_name) }}</td>
                                        <td>{{ htmlspecialchars($item->size) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('shop.index') }}" class="os-btn os-btn-black me-3">Continue Shopping</a>
                            <a href="{{ route('home') }}" class="os-btn">Go to Homepage</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
