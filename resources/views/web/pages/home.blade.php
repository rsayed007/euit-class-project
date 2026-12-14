@extends('web.layouts.app')


@section('main-content')

<!-- ============ HERO SLIDER (Bootstrap Carousel) ============ -->
<section class="hero">
  <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <!-- indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
    </div>

    <!-- slides -->
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="assets/img/slide1.svg" alt="Winter collection">
        <div class="carousel-caption">
          <span class="badge text-bg-warning mb-2">Limited Time</span>
          <h2 class="display-5 fw-bold">Winter Collection 2026</h2>
          <p class="d-none d-md-block">Warm jackets, hoodies and more — up to 50% off.</p>
          <a href="shop.html" class="btn btn-light btn-lg">Shop Now <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="assets/img/slide2.svg" alt="New arrivals">
        <div class="carousel-caption">
          <span class="badge text-bg-light text-dark mb-2">New In</span>
          <h2 class="display-5 fw-bold">New Arrivals Are Here</h2>
          <p class="d-none d-md-block">Fresh styles added to the store every week.</p>
          <a href="shop.html" class="btn btn-light btn-lg">Explore <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="assets/img/slide3.svg" alt="Free shipping">
        <div class="carousel-caption">
          <span class="badge text-bg-dark mb-2">Offer</span>
          <h2 class="display-5 fw-bold">Free Shipping Over $99</h2>
          <p class="d-none d-md-block">Fast delivery all over the country.</p>
          <a href="shop.html" class="btn btn-light btn-lg">Start Shopping <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <!-- prev / next -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>

<!-- ============ FEATURE STRIP ============ -->
<section class="py-4 border-bottom">
  <div class="container">
    <div class="row g-4 text-center text-md-start">
      <div class="col-6 col-lg-3">
        <div class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
          <i class="bi bi-truck"></i>
          <div><h6 class="mb-0 fw-bold">Free Shipping</h6><small class="text-muted">On orders over $99</small></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
          <i class="bi bi-arrow-counterclockwise"></i>
          <div><h6 class="mb-0 fw-bold">Easy Returns</h6><small class="text-muted">30 days return policy</small></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
          <i class="bi bi-shield-check"></i>
          <div><h6 class="mb-0 fw-bold">Secure Payment</h6><small class="text-muted">100% protected</small></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
          <i class="bi bi-headset"></i>
          <div><h6 class="mb-0 fw-bold">24/7 Support</h6><small class="text-muted">Always here to help</small></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ CATEGORY PROMO ============ -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <a href="shop.html?cat=men" class="promo-card">
          <img src="assets/img/promo1.svg" alt="Men's fashion">
        </a>
      </div>
      <div class="col-md-6">
        <a href="shop.html?cat=women" class="promo-card">
          <img src="assets/img/promo2.svg" alt="Women's picks">
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ============ FEATURED PRODUCTS ============ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="h3 fw-bold mb-1">Featured Products</h2>
        <p class="text-muted mb-0">Hand-picked items our customers love</p>
      </div>
      <a href="shop.html" class="btn btn-outline-primary btn-sm">View All <i class="bi bi-arrow-right"></i></a>
    </div>

    <!-- products are injected by JS -->
    <div class="row g-4" id="featuredGrid"></div>
  </div>
</section>

<!-- ============ MID BANNER ============ -->
<section class="py-5">
  <div class="container">
    <div class="p-5 rounded-4 text-white" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <h3 class="fw-bold mb-2">Get 20% off your first order</h3>
          <p class="mb-0 opacity-75">Use coupon code <strong>WELCOME20</strong> at checkout.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="shop.html" class="btn btn-light btn-lg">Shop Now</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ LATEST PRODUCTS ============ -->
<section class="pb-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="h3 fw-bold mb-1">Latest Arrivals</h2>
        <p class="text-muted mb-0">Just landed in the store</p>
      </div>
      <a href="shop.html" class="btn btn-outline-primary btn-sm">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4" id="latestGrid"></div>
  </div>
</section>
    
@endsection
