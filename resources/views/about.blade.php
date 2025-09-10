@extends('layout.front')
@section('content')



<main>
    <!-- slider area start -->
    <section class="slider__area p-relative">
        <div class="slider-active">

            <!-- Slide 1 -->
            <div class="single-slider slider__height d-flex align-items-center" data-background="assets/front/img/slider/bg4.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-8 col-sm-10 col-12">
                            <div class="slider__content">
                                <h2 data-animation="fadeInUp" data-delay=".2s">At PCLUXE, every stitch tells <br> a story of excellence.</h2>
                                <p data-animation="fadeInUp" data-delay=".4s">it’s a lifestyle made for those who demand quality without compromise.</p>
                                <a href="{{ route('shop.index') }}" class="os-btn os-btn-2" data-animation="fadeInUp" data-delay=".6s">Shop Our Collection</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
    <!-- slider area end -->

    <!-- Brand Story Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="assets/front/img/poco/crop top1.jpg" alt="Brand Image 1" class="img-fluid rounded shadow-sm mb-3" style="height: 250px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="col-6">
                            <img src="assets/front/img/poco/crop-top3.png" alt="Brand Image 2" class="img-fluid rounded shadow-sm" style="height: 250px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="col-12">
                            <img src="assets/front/img/poco/cap1.png" alt="Brand Image 3" class="img-fluid rounded shadow-sm" style="height: 250px; width: 100%; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">The PCLUXE Ethos</h2>
                    <p class="lead">Where style meets purpose and every stitch tells a story.</p>

                    <p>At PCLUXE, we believe fashion should be both beautiful and responsible. Our journey began with a simple question: How can we create clothing that looks good, feels good, and does good?</p>

                    <p>Today, we're proud to be a leader in sustainable fashion, using <?= rand(70, 95) ?>% eco-friendly materials and ethical production methods. Each collection is thoughtfully designed to stand the test of time, reducing waste and promoting a more conscious approach to style.</p>

                    <p>With <?= number_format(rand(500000, 2000000)) ?>+ pieces sold to <?= number_format(rand(50000, 200000)) ?>+ satisfied customers across <?= rand(45, 80) ?> countries, we're proving that fashion can be both stylish and sustainable.</p>

                    <div class="mt-4">
                        <a href="{{ route('shop.index') }}" class="os-btn os-btn-2" data-animation="fadeInUp" data-delay=".6s">Shop Our Collection</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Founder Section -->
    <section class="py-5 bg-dark text-white">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-4">
                    <img src="assets/front/img/poco/poco.png" alt="Founder" class="img-fluid rounded shadow" style="height: 500px; width: 100%; object-fit: cover;">
                </div>
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-4">Meet Our Founder</h2>
                    <h4 class="text-primary mb-3">Alex Morgan</h4>

                    <p class="lead">"Fashion should empower both the wearer and the maker."</p>

                    <p>Alex Morgan founded PCLUXE in <?= date('Y') - rand(5, 8) ?> with a vision to revolutionize the fashion industry. With a background in sustainable design and a passion for ethical business practices, Alex set out to create a brand that would prove style and sustainability could coexist.</p>

                    <p>What began as a small collection of <?= rand(10, 20) ?> pieces has grown into an internationally recognized brand, thanks to Alex's unwavering commitment to quality, ethics, and innovative design.</p>

                    <p>Under Alex's leadership, PCLUXE has achieved:</p>

                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> <?= rand(70, 95) ?>% reduction in water usage compared to industry standards</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Living wages for all <?= rand(100, 500) ?>+ workers in our supply chain</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> <?= rand(95, 99) ?>% customer satisfaction rate</li>
                        <li><i class="fas fa-check-circle text-primary me-2"></i> <?= number_format(rand(500000, 2000000)) ?>+ sustainable garments produced</li>
                    </ul>

                    <div class="mt-4">
                        <a href="{{ route('shop.index') }}" class="os-btn os-btn-2" data-animation="fadeInUp" data-delay=".6s">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Our Core Values</h2>
                    <div class="divider mx-auto bg-dark mb-4"></div>
                    <p class="lead">The foundation of everything we create</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-light text-dark rounded-circle mx-auto mb-4">
                                <i class="fas fa-fist-raised fa-2x"></i>
                            </div>
                            <h4 class="mb-3">Empowerment</h4>
                            <p>Every thread is stitched with the belief that you are enough and capable of greatness. We design to inspire confidence and self-expression.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-light text-dark rounded-circle mx-auto mb-4">
                                <i class="fas fa-palette fa-2x"></i>
                            </div>
                            <h4 class="mb-3">Creativity</h4>
                            <p>We fuse bold design with authentic expression, creating fashion that speaks. Each collection tells a unique story through innovative craftsmanship.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-light text-dark rounded-circle mx-auto mb-4">
                                <i class="fas fa-award fa-2x"></i>
                            </div>
                            <h4 class="mb-3">Quality</h4>
                            <p>We deliver excellence — from fabric to fit — because our customers deserve the best. Each garment undergoes rigorous quality checks.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-light text-dark rounded-circle mx-auto mb-4">
                                <i class="fas fa-heart fa-2x"></i>
                            </div>
                            <h4 class="mb-3">Authenticity</h4>
                            <p>We stay rooted in our origin, proud of our journey, and transparent in our purpose. What you see is what you get - no compromises.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-light text-dark rounded-circle mx-auto mb-4">
                                <i class="fas fa-fire fa-2x"></i>
                            </div>
                            <h4 class="mb-3">Resilience</h4>
                            <p>Like our founder's story, we rise above, we push forward, and we encourage others to do the same. Challenges fuel our innovation.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-dark text-white">
        <div class="container py-5">
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="counter-box">
                        <h2 class="display-4 fw-bold">200+</h2>
                        <p class="mb-0">Products Sold</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="counter-box">
                        <h2 class="display-4 fw-bold">95+</h2>
                        <p class="mb-0">Good Reviews</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="counter-box">
                        <h2 class="display-4 fw-bold">24/7</h2>
                        <p class="mb-0">Availability</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="counter-box">
                        <h2 class="display-4 fw-bold">98%</h2>
                        <p class="mb-0">Happy Customers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-3">Ready to Experience PCLUXE?</h2>
                    <p class="lead mb-0">WHERE EVERY STITCH TELLS A STORY.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('shop.index') }}" class="os-btn os-btn-2" data-animation="fadeInUp" data-delay=".6s">Shop Our Collection</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    .divider {
        width: 80px;
        height: 3px;
    }

    .icon-box {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .counter-box {
        padding: 20px;
    }
</style>


 @endsection()