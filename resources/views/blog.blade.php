@extends('layout.front')
@section('content')


<main>

   

      <!-- blog area start -->
    <section class="blog__area pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section__title-wrapper text-center mb-55">
                        <div class="section__title mb-10">
                            <h2>Our Blog Posts</h2>
                        </div>
                        <div class="section__sub-title">
                            <p>Welcome to fashion that speaks volumes.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="blog__slider owl-carousel">
                        <div class="blog__item mb-30">
                            <div class="blog__thumb fix">
                                <a href="#" class="w-img"><img src="assets/front/img/blog/blog3.jpg" alt="blog"></a>
                            </div>

                        </div>
                        <div class="blog__item mb-30">
                            <div class="blog__thumb fix">
                                <a href="#" class="w-img"><img src="assets/front/img/blog/blog1.jpg" alt="blog"></a>
                            </div>

                        </div>
                        <div class="blog__item mb-30">
                            <div class="blog__thumb fix">
                                <a href="#" class="w-img"><img src="assets/front/img/blog/blog4.jpg" alt="blog"></a>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog area end -->


</main>







 @endsection()