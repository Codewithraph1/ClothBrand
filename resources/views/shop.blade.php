@extends('layout.front') {{-- Changed to extend 'front' --}}

@section('title', 'Shop')

@section('content')
<section class="shop__area pt-100 pb-100">
    <div class="container">
        <div class="row">
            <div class="col-xl-9 col-lg-9 col-md-8">
                <div class="shop__content-area">
                    <div class="shop__header d-sm-flex justify-content-between align-items-center mb-40">
                        <div class="shop__header-left">
                            <div class="show-text">
                                {{-- Use paginator methods for displaying results count --}}
                                <span>Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results</span>
                            </div>
                        </div>
                        <div class="shop__header-right d-flex align-items-center justify-content-between justify-content-sm-end">
                            <div class="sort-wrapper mr-30 pr-25 p-relative">
                                <a href="{{ route('shop.index') }}">View all Product</a>
                            </div>
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-grid-tab" data-bs-toggle="pill" href="#pills-grid" role="tab" aria-controls="pills-grid" aria-selected="true"><i class="fas fa-th"></i></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-list-tab" data-bs-toggle="pill" href="#pills-list" role="tab" aria-controls="pills-list" aria-selected="false"><i class="fas fa-list-ul"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-grid" role="tabpanel" aria-labelledby="pills-grid-tab">
                            <div class="row custom-row-10">
                                @forelse ($products as $product)
                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 custom-col-10">
                                    <div class="product__wrapper mb-60">
                                        <div class="product__thumb">
                                            <a href="{{ route('shop.product_details', $product->id) }}" class="w-img">
                                                @if ($product->image)
                                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ htmlspecialchars($product->product_name) }}" width="400" height="300">
                                                @else
                                                    <img src="[https://placehold.co/250x200/cccccc/333333?text=No+Image](https://placehold.co/250x200/cccccc/333333?text=No+Image)" alt="No Image">
                                                @endif
                                            </a>
                                            @if($product->type == 'latest update')
                                            <div class="product__sale">
                                                <span class="new">New</span>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="product__content p-relative">
                                            <div class="product__content-inner">
                                                <h4><a href="{{ route('shop.product_details', $product->id) }}">{{ htmlspecialchars($product->product_name) }}</a></h4>
                                                <div class="product__price transition-3">
                                                    <span>${{ number_format($product->price, 2) }}</span>
                                                    @if($product->type == 'top product')
                                                    <span class="old-price">${{ number_format($product->price * 1.2, 2) }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="add-cart p-absolute transition-3">
                                                <a href="{{ route('shop.product_details', $product->id) }}" >+ View Product</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center">
                                    <p>No products found matching your criteria.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-list" role="tabpanel" aria-labelledby="pills-list-tab">
                            @forelse ($products as $product)
                            <div class="product__wrapper mb-40 list">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4">
                                        <div class="product__thumb">
                                            <a href="{{ route('shop.product_details', $product->id) }}" class="w-img">
                                                @if ($product->image)
                                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ htmlspecialchars($product->product_name) }}">
                                                @else
                                                    <img src="[https://placehold.co/250x200/cccccc/333333?text=No+Image](https://placehold.co/250x200/cccccc/333333?text=No+Image)" alt="No Image">
                                                @endif
                                            </a>
                                            @if($product->type == 'latest update')
                                            <div class="product__sale">
                                                <span class="new">New</span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-8 col-lg-8">
                                        <div class="product__content p-relative">
                                            <div class="product__content-inner list">
                                                <h4><a href="{{ route('shop.product_details', $product->id) }}">{{ htmlspecialchars($product->product_name) }}</a></h4>
                                                <div class="product__price-2 mb-10">
                                                    <span>${{ number_format($product->price, 2) }}</span>
                                                    @if($product->type == 'top product')
                                                    <span class="old-price">${{ number_format($product->price * 1.2, 2) }}</span>
                                                    @endif
                                                </div>
                                                <p>{{ htmlspecialchars(Str::limit($product->description, 150)) }}</p>
                                                <div class="product__list mb-30">
                                                    <ul>
                                                        <li><span>Category: {{ $product->category }}</span></li>
                                                        <li><span>Size: {{ $product->size ?? 'All Size Available' }}</span></li>
                                                        <li><span>Status: {{ $product->status }}</span></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="add-cart-list d-sm-flex align-items-center">
                                                <a href="{{ route('shop.product_details', $product->id) }}" class="add-cart-btn mr-10" >+ View Product</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center">
                                <p>No products found matching your criteria.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="row mt-40">
                        <div class="col-xl-12">
                            <div class="shop-pagination-wrapper d-md-flex justify-content-between align-items-center">
                                <div class="basic-pagination">
                                    {{-- Laravel's pagination links --}}
                                    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                                </div>
                                <div class="shop__header-left">
                                    <div class="show-text bottom">
                                        <span>Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4">
                <div class="shop__sidebar">
                    <div class="sidebar__widget mb-55">
                        <div class="sidebar__widget-title mb-25">
                            <h3>Product Categories</h3>
                        </div>
                        <div class="sidebar__widget-content">
                            <div class="categories">
                                <div id="accordion">
                                    @foreach($allowedCategories as $index => $category)
                                    <div class="card">
                                        <div class="card-header white-bg" id="{{ strtolower(str_replace(' ', '-', $category)) }}">
                                            <h5 class="mb-0">
                                                <button class="shop-accordion-btn {{ $index > 0 ? 'collapsed' : '' }}" data-bs-toggle="collapse" data-bs-target="#collapse{{ strtolower(str_replace(' ', '-', $category)) }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="collapse{{ strtolower(str_replace(' ', '-', $category)) }}">
                                                    {{ $category }}
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapse{{ strtolower(str_replace(' ', '-', $category)) }}" class="collapse {{ request('category') == $category ? 'show' : '' }}" aria-labelledby="{{ strtolower(str_replace(' ', '-', $category)) }}" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                <div class="categories__list">
                                                    <ul>
                                                        <li><a href="{{ route('shop.index', array_merge(request()->except('page', 'category'), ['category' => $category])) }}">View All</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    {{-- Option to clear category filter --}}
                                    <div class="card">
                                        <div class="card-header white-bg">
                                            <h5 class="mb-0">
                                                <a href="{{ route('shop.index', request()->except('category', 'page')) }}" class="shop-accordion-btn">Clear Category Filter</a>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar__widget mb-55">
                        <div class="sidebar__widget-title mb-30">
                            <h3>Filter By Size</h3>
                        </div>
                        <div class="sidebar__widget-content">
                            <div class="size">
                                <ul>
                                    @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $s)
                                        <li class="{{ request('size') == $s ? 'active' : '' }}">
                                            <a href="{{ route('shop.index', array_merge(request()->except('page', 'size'), ['size' => $s])) }}">{{ $s }}</a>
                                        </li>
                                    @endforeach
                                    {{-- Option to clear size filter --}}
                                    <li><a href="{{ route('shop.index', request()->except('size', 'page')) }}">Clear Size Filter</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar__widget mb-50">
                        <div class="sidebar__widget-title mb-25">
                            <h3>Featured Products</h3>
                        </div>
                        <div class="sidebar__widget-content">
                            <div class="features__product">
                                <ul>
                                    @foreach($featured_products as $featured)
                                    <li class="mb-20">
                                        <div class="featires__product-wrapper d-flex">
                                            <div class="features__product-thumb mr-15">
                                                <a href="{{ route('shop.product_details', $featured->id) }}">
                                                    @if ($featured->image)
                                                        <img src="{{ asset('storage/' . $featured->image) }}" alt="{{ htmlspecialchars($featured->product_name) }}" style="width: 80px; height: 80px; object-fit: cover;">
                                                    @else
                                                        <img src="[https://placehold.co/80x80/cccccc/333333?text=No+Image](https://placehold.co/80x80/cccccc/333333?text=No+Image)" alt="No Image" style="width: 80px; height: 80px; object-fit: cover;">
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="features__product-content">
                                                <h5><a href="{{ route('shop.product_details', $featured->id) }}">{{ htmlspecialchars($featured->product_name) }}</a></h5>
                                                <div class="price">
                                                    <span>${{ number_format($featured->price, 2) }}</span>
                                                    <span class="price-old">${{ number_format($featured->price * 1.2, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
