<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>PCLUXE</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PCLUXE Collection offers premium, trend-forward fashion for modern men and women. Discover timeless pieces, bold styles, and everyday elegance—crafted to elevate your wardrobe with luxury and confidence.">


    <!-- Classic favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/front/favicon/favicon.ico') }}" type="image/x-icon">
    <!-- PNG favicons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/front/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/front/favicon/favicon-16x16.png') }}">
    <!-- Apple Touch Icons -->
    <link rel="apple-touch-icon" href="{{ asset('assets/front/favicon/apple-touch-icon.png') }}">
    <!-- Android -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/front/favicon/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/front/favicon/android-chrome-512x512.png') }}">
    <!-- Manifest for PWA -->
    <link rel="manifest" href="{{ asset('assets/front/favicon/site.webmanifest') }}">
    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/preloader.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/metisMenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/jquery.fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/fontAwesome5Pro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}">
    <!-- <link rel="stylesheet" href="{{ asset('path/to/your/front-end.css') }}"> -->

    <!-- Google Translate Script -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en'
            }, 'google_translate_element');
        }
    </script>

    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    </div>
</head>

<body>


    <!-- prealoder area start -->
    <div id="loading">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <div class="object" id="first_object"></div>
                <div class="object" id="second_object"></div>
                <div class="object" id="third_object"></div>
            </div>
        </div>
    </div>
    <!-- prealoder area end -->

    <!-- header area start -->
    <header>
        <div id="header-sticky" class="header__area grey-bg">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4">
                        <div class="logo">
                            <a href="{{ url('/') }}">
                                <h2 style="font-family: Georgia, 'Times New Roman', Times, serif; ">PCLUXE</h2>
                            </a>

                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8">
                        <div class="header__right p-relative d-flex justify-content-between align-items-center">
                            <div class="main-menu d-none d-lg-block">
                                <nav>
                                    <ul>
                                        <li><a href="{{ url('/') }}">HOME</a>

                                        </li>
                                        <li><a href="{{ route('shop.index') }}">SHOP</a>

                                        </li>
                                        <li><a href="about">ABOUT</a>
                                        <li><a href="blog">BLOG</a>

                                        <li><a href="{{ route('contact.show') }}">CONTACT</a></li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="mobile-menu-btn d-lg-none">
                                <a href="javascript:void(0);" class="mobile-menu-toggle"><i class="fas fa-bars"></i></a>
                            </div>
                            <div class="header__action">
                                <ul>

                                    <li>
                                        <a href="javascript:void(0);" class="cart"><i class="ion-bag"></i> Cart
                                            <span>({{ $cartCount }})</span>
                                        </a>
                                        <div class="mini-cart">
                                            <div class="mini-cart-inner">
                                                <ul class="mini-cart-list">
                                                    @forelse($miniCartItems as $item)
                                                    <li>
                                                        <div class="cart-img f-left">
                                                            <a href="{{ route('shop.product_details', $item->product_id) }}">
                                                                @if ($item->image)
                                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ htmlspecialchars($item->product_name) }}" />
                                                                @else
                                                                <img src="https://placehold.co/60x60/cccccc/333333?text=No+Image" alt="No Image" />
                                                                @endif
                                                            </a>
                                                        </div>
                                                        <div class="cart-content f-left text-start">
                                                            <h5>
                                                                <a href="{{ route('shop.product_details', $item->product_id) }}">
                                                                    {{ htmlspecialchars($item->product_name) }} (Size: {{ htmlspecialchars($item->size) }})
                                                                </a>
                                                            </h5>
                                                            <div class="cart-price">
                                                                <span class="ammount">{{ $item->quantity }} <i class="fas fa-times"></i></span>
                                                                <span class="price">${{ number_format($item->price, 2) }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="del-icon f-right mt-30">
                                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" style="background:none; border:none; padding:0; cursor:pointer;">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </li>
                                                    @empty
                                                    <li class="text-center">Your cart is empty</li>
                                                    @endforelse
                                                </ul>
                                                <div class="total-price d-flex justify-content-between mb-30">
                                                    <span>Subtotal:</span>
                                                    <span>${{ number_format($miniCartSubtotal, 2) }}</span>
                                                </div>
                                                <div class="checkout-link">
                                                    <a href="{{ route('cart.index') }}" class="os-btn">View Cart</a>
                                                    <a class="os-btn os-btn-black" href="{{ route('checkout.index') }}">Checkout</a> {{-- Replace # with actual checkout route --}}
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li> <a href="javascript:void(0);"><i class="far fa-bars"></i></a>
                                        <ul class="extra-info">
                                            <li>
                                                <div class="my-account">
                                                    <div class="extra-title">
                                                        <h5>My Account</h5>
                                                    </div>
                                                    <ul>
                                                        <li><a href="{{ route('cart.index') }}">Cart</a></li>
                                                        <li><a href="{{ route('checkout.index') }}">Checkout</a></li>
                                                        <li><a href="{{ route('track.order') }}">Track Package</a></li>
                                                    </ul>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="lang">
                                                    <div class="extra-title">
                                                        <h5>Language</h5>
                                                    </div>
                                                    <ul>
                                                        <li><div id="google_translate_element"></div></li>
                                                    </ul>
                                                </div>
                                            </li>

                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header area end -->

    <!-- scroll up area start -->
    <div class="scroll-up" id="scroll" style="display: none;">
        <a href="javascript:void(0);"><i class="fas fa-level-up-alt"></i></a>
    </div>
    <!-- scroll up area end -->



    <!-- extra info area start -->
    <section class="extra__info transition-3">
        <div class="extra__info-inner">
            <div class="extra__info-close text-end">
                <a href="javascript:void(0);" class="extra__info-close-btn"><i class="fal fa-times"></i></a>
            </div>
            <!-- side-mobile-menu start -->
            <nav class="side-mobile-menu d-block d-lg-none">
                <ul id="mobile-menu-active">
                    <li><a href="{{ url('/') }}">HOME</a>

                    </li>
                    <li><a href="{{ route('shop.index') }}">SHOP</a>
                    </li>

                    <li><a href="about">ABOUT</a>
                    <li><a href="blog">BLOG</a>

                    <li><a href="{{ route('contact.show') }}">CONTACT</a></li>



                </ul>
            </nav>
            <!-- side-mobile-menu end -->
        </div>
    </section>
    <div class="body-overlay transition-3"></div>
    <!-- extra info area end -->



    <div class="content">
        @yield('content')
    </div>


    <!-- footer area start -->
    <section class="footer__area footer-bg">
        <div class="footer__top pt-100 pb-60">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        <div class="footer__widget mb-30">
                            <div class="footer__widget-title mb-25">
                                <a href="{{ url('/') }}">
                                    <h2 style="font-family: Georgia, 'Times New Roman', Times, serif; color: azure; ">PCLUXE</h2>
                                </a>
                                <!-- <a href="index.html"><img src="assets/img/logo/logo-2.png" alt="logo"></a> -->
                            </div>
                            <div class="footer__widget-content">
                                <p>At PCLUXE, every stitch tells a story of excellence. We believe fashion should not only look good but feel powerful. Our pieces are crafted with precision, premium materials, and a passion for timeless elegance. From street-inspired classics to bold luxury statements, PCLUXE is more than a brand — it’s a lifestyle made for those who demand quality without compromise.</p>
                                <div class="footer__contact">
                                    <ul>
                                        <li>
                                            <div class="icon">
                                                <i class="fal fa-map-marker-alt"></i>
                                            </div>
                                            <div class="text">
                                                <span>Add: address.</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="icon">
                                                <i class="fal fa-envelope-open-text"></i>
                                            </div>
                                            <div class="text">
                                                <span>Email: email</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="icon">
                                                <i class="fal fa-phone-alt"></i>
                                            </div>
                                            <div class="text">
                                                <span>Phone Number: number</span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-12">
                        <div class="footer__widget mb-30">
                            <div class="footer__widget-title">
                                <h5>Information</h5>
                            </div>
                            <div class="footer__widget-content">
                                <div class="footer__links">
                                    <ul>
                                        <li><a href="about">About Us</a></li>
                                        <li><a href="{{ route('track.order') }}">Delivery Tracking</a></li>
                                        <li><a href="#">Privacy Policy</a></li>
                                        <li><a href="#">Terms & Condition</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-12">
                        <div class="footer__widget mb-30">
                            <div class="footer__widget-title mb-25">
                                <h5>Follow Us</h5>
                            </div>
                            <div class="footer__widget-content">
                                <div class="footer__social">
                                    <a href="[https://wa.me/your-number](https://wa.me/your-number)" target="_blank" class="me-3">
                                        <i class="fab fa-whatsapp fa-lg"></i>
                                    </a>
                                    <a href="[https://www.tiktok.com/@yourhandle](https://www.tiktok.com/@yourhandle)" target="_blank" class="me-3">
                                        <i class="fab fa-tiktok fa-lg"></i>
                                    </a>
                                    <a href="[https://www.instagram.com/yourhandle](https://www.instagram.com/yourhandle)" target="_blank" class="me-3">
                                        <i class="fab fa-instagram fa-lg"></i>
                                    </a>
                                    <a href="[https://www.facebook.com/yourhandle](https://www.facebook.com/yourhandle)" target="_blank">
                                        <i class="fab fa-facebook-f fa-lg"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-7">
                        <div class="footer__copyright">
                            <p>Copyright © 2025<a href="#">Pcluxe</a> all rights reserved. Powered by <a href="https://raphonyeka.com/">@codewithraph</a></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- footer area end -->

    <!-- JS here -->
    <script src="{{ asset('assets/front/js/vendor/jquery.js') }}"></script>
    <script src="{{ asset('assets/front/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/front/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/jquery-ui-slider-range.js') }}"></script>
    <script src="{{ asset('assets/front/js/ajax-form.js') }}"></script>
    <script src="{{ asset('assets/front/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/main.js') }}"></script>
    <!-- Bootstrap JS Bundle with Popper (added from previous layouts/front.blade.php) -->
    <script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>

</html>