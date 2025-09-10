@extends('layout.admin')
@section('content')

 <div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
                <i class="bi bi-globe2 small me-2"></i> Dashboard
            </li>
        </ol>
    </nav>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
    <div class="col">
        <div class="card widget h-100">
            <div class="card-body text-center">
                <div class="display-5">
                    <i class="bi bi-receipt text-secondary"></i>
                </div>
                <h5 class="my-3">Total Orders</h5>
                <div class="text-muted">{{ $totalOrders }} total Orders</div>
                <div class="progress mt-3" style="height: 5px">
                    <div class="progress-bar bg-secondary" role="progressbar" style="width: {{ $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0 }}%" aria-valuenow="{{ $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card widget h-100">
            <div class="card-body text-center">
                <div class="display-5">
                    <i class="bi bi-truck text-success"></i>
                </div>
                <h5 class="my-3">Completed Orders</h5>
                <div class="text-muted">{{ $completedOrders }} Packages</div>
                <div class="progress mt-3" style="height: 5px">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0 }}%" aria-valuenow="{{ $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card widget h-100">
            <div class="card-body text-center">
                <div class="display-5">
                    <i class="bi bi-cursor text-primary"></i>
                </div>
                <h5 class="my-3">Processing Orders</h5>
                <div class="text-muted">{{ $processingOrders }} in transit Packages</div>
                <div class="progress mt-3" style="height: 5px">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $totalOrders > 0 ? ($processingOrders / $totalOrders) * 100 : 0 }}%" aria-valuenow="{{ $totalOrders > 0 ? ($processingOrders / $totalOrders) * 100 : 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card widget h-100">
            <div class="card-body text-center">
                <div class="display-5">
                    <i class="bi bi-receipt text-warning"></i>
                </div>
                <h5 class="my-3">Pending Orders</h5>
                <div class="text-muted">{{ $pendingOrders }} Items</div>
                <div class="progress mt-3" style="height: 5px">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $totalOrders > 0 ? ($pendingOrders / $totalOrders) * 100 : 0 }}%" aria-valuenow="{{ $totalOrders > 0 ? ($pendingOrders / $totalOrders) * 100 : 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card widget h-100">
            <div class="card-body text-center">
                <div class="display-5">
                    <i class="bi bi-bar-chart text-info"></i>
                </div>
                <h5 class="my-3">Total Items Sold</h5>
                <div class="text-muted">{{ $totalItemsSold }}</div>
                <div class="progress mt-3" style="height: 5px">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card widget h-100">
            <div class="card-body text-center">
                <div class="display-5">
                    <i class="bi bi-cash text-success"></i>
                </div>
                <h5 class="my-3">Total Earnings</h5>
                <div class="text-muted">${{ number_format($totalEarnings, 2) }}</div>
                <div class="progress mt-3" style="height: 5px">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12"> {{-- Full width for total customers card --}}
        <div class="card widget h-100">
            <div class="card-body text-center">
                <div class="display-5">
                    <i class="bi bi-people text-primary"></i>
                </div>
                <h5 class="my-3">Total Customers</h5>
                <div class="text-muted">{{ $total_customers }} Customers</div>
                <div class="progress mt-3" style="height: 5px">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customers table with new sorting and pagination -->
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card widget">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title">Customers List</h5>
                <div class="dropdown ms-auto">
                    <a href="#" data-bs-toggle="dropdown" class="btn btn-sm btn-floating" aria-haspopup="true" aria-expanded="false">
                        <i class="bi bi-three-dots"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="#" class="dropdown-item">Export CSV</a>
                        <a href="#" class="dropdown-item">Print List</a>
                    </div>
                </div>
            </div>

            <!-- Sorting and items per page form -->
            <div class="card-body">
                <div class="d-md-flex gap-4 align-items-center">
                    <form class="mb-3 mb-md-0" method="get" action="{{ route('admin.dashboard') }}"> {{-- Changed action to admin.dashboard --}}
                        <div class="row g-3">
                            <div class="col-md-6">
                                <select class="form-select" name="sort" onchange="this.form.submit()">
                                    <option value="desc" {{ $sort == 'desc' ? 'selected' : '' }}>Newest First</option>
                                    <option value="asc" {{ $sort == 'asc' ? 'selected' : '' }}>Oldest First</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select class="form-select" name="per_page" onchange="this.form.submit()">
                                    <option value="10" {{ $items_per_page == 10 ? 'selected' : '' }}>10 per page</option>
                                    <option value="20" {{ $items_per_page == 20 ? 'selected' : '' }}>20 per page</option>
                                    <option value="30" {{ $items_per_page == 30 ? 'selected' : '' }}>30 per page</option>
                                    <option value="40" {{ $items_per_page == 40 ? 'selected' : '' }}>40 per page</option>
                                    <option value="50" {{ $items_per_page == 50 ? 'selected' : '' }}>50 per page</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <p class="text-muted mt-3">Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }} of <span><strong style="color: green;">{{ $total_customers }} Users</strong> total customers</span></p>

                <div class="table-responsive" tabindex="1" style="overflow: hidden; outline: none;">
                    <table class="table table-custom mb-0" id="recent-products">
                        <thead>
                            <tr>
                                <th><input class="form-check-input select-all" type="checkbox" data-select-all-target="#recent-products" id="defaultCheck1"></th>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Registered</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                            <tr>
                                <td><input class="form-check-input" type="checkbox"></td>
                                <td>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                                <td>{{ htmlspecialchars($customer->first_name . ' ' . $customer->last_name) }}</td>
                                <td>{{ htmlspecialchars($customer->email) }}</td>
                                <td>{{ htmlspecialchars($customer->phone) }}</td>
                                <td>{{ \Carbon\Carbon::parse($customer->registered_at)->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <div class="d-flex">
                                        <div class="dropdown ms-auto">
                                            <a href="#" data-bs-toggle="dropdown" class="btn btn-floating" aria-haspopup="true" aria-expanded="false">
                                                <i class="bi bi-three-dots"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end" style="margin: 0px;">
                                                {{-- You might want to link to a customer details page or a filtered orders page --}}
                                                <a href="{{ route('admin.orders.index', ['email' => $customer->email]) }}" class="dropdown-item">View Orders</a>
                                                {{-- Add other actions like 'Edit Customer' if you have a dedicated customer model/management --}}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No customers found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav class="mt-4" aria-label="Page navigation example">
                    {{ $customers->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
    </div>
</div>
 @endsection()