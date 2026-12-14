
<!-- ============ TOP BAR ============ -->
<div class="topbar d-none d-md-block">
  <div class="container d-flex justify-content-between">
    <span><i class="bi bi-telephone me-1"></i> +880 1700-000000 &nbsp;|&nbsp;
          <i class="bi bi-envelope me-1"></i> support@shopmate.com</span>
    <span>
      <a href="{{ route('login') }}" class="me-3"><i class="bi bi-person me-1"></i>Login</a>
      <a href="{{ route('register') }}">Register</a>
    </span>
  </div>
</div>

<!-- ============ NAVBAR ============ -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand text-primary" href="index.html">
      <i class="bi bi-bag-check-fill me-1"></i>ShopMate
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="shop.html">Shop</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="shop.html?cat=men">Men</a></li>
            <li><a class="dropdown-item" href="shop.html?cat=women">Women</a></li>
            <li><a class="dropdown-item" href="shop.html?cat=shoes">Shoes</a></li>
            <li><a class="dropdown-item" href="shop.html?cat=bags">Bags</a></li>
            <li><a class="dropdown-item" href="shop.html?cat=gadget">Gadgets</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
      </ul>

      <!-- search -->
      <form class="d-flex me-lg-3 my-2 my-lg-0" onsubmit="event.preventDefault(); location.href='shop.html?q='+encodeURIComponent(this.q.value);">
        <div class="input-group input-group-sm">
          <input class="form-control" type="search" name="q" placeholder="Search products...">
          <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </div>
      </form>

      <!-- icons -->
      <div class="d-flex align-items-center">
        <a href="wishlist.html" class="icon-btn">
          <i class="bi bi-heart fs-5"></i>
          <span class="badge rounded-pill text-bg-danger wish-count d-none">0</span>
        </a>
        <a href="cart.html" class="icon-btn">
          <i class="bi bi-cart3 fs-5"></i>
          <span class="badge rounded-pill text-bg-primary cart-count d-none">0</span>
        </a>
        <a href="login.html" class="icon-btn d-lg-none"><i class="bi bi-person fs-5"></i></a>
      </div>
    </div>
  </div>
</nav>
