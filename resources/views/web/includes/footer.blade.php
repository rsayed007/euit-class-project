
<!-- ============ NEWSLETTER ============ -->
<section class="py-5 bg-primary text-white">
  <div class="container">
    <div class="row align-items-center g-3">
      <div class="col-lg-6">
        <h3 class="fw-bold mb-1">Subscribe to our newsletter</h3>
        <p class="mb-0 opacity-75">Get the latest offers and new arrivals in your inbox.</p>
      </div>
      <div class="col-lg-6">
        <form class="d-flex gap-2" onsubmit="event.preventDefault(); showToast('Thanks for subscribing!'); this.reset();">
          <input type="email" class="form-control form-control-lg" placeholder="Your email address" required>
          <button class="btn btn-dark btn-lg px-4">Subscribe</button>
        </form>
      </div>
    </div>
  </div>
</section>



<footer class="pt-5 pb-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5 class="text-white fw-bold mb-3"><i class="bi bi-bag-check-fill me-1"></i>ShopMate</h5>
        <p class="small">A demo e-commerce template built with HTML5 and Bootstrap 5 for the Web Development course.</p>
        <div class="d-flex gap-2 mt-3">
          <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">Shop</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="shop.html?cat=men">Men</a></li>
          <li><a href="shop.html?cat=women">Women</a></li>
          <li><a href="shop.html?cat=shoes">Shoes</a></li>
          <li><a href="shop.html?cat=bags">Bags</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">Account</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="login.html">Login</a></li>
          <li><a href="register.html">Register</a></li>
          <li><a href="cart.html">My Cart</a></li>
          <li><a href="wishlist.html">Wishlist</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">Company</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="about.html">About Us</a></li>
          <li><a href="contact.html">Contact</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">We Accept</h6>
        <div class="d-flex flex-wrap gap-2 fs-3">
          <i class="bi bi-credit-card-2-front"></i>
          <i class="bi bi-paypal"></i>
          <i class="bi bi-wallet2"></i>
          <i class="bi bi-cash-coin"></i>
        </div>
      </div>
    </div>

    <hr class="border-secondary my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between small">
      <span>&copy; 2026 ShopMate. All rights reserved.</span>
      <span>Built with Bootstrap 5 &middot; Course demo template</span>
    </div>
  </div>
</footer>

<!-- Bootstrap 5 JS bundle, includes Popper (local copy) -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- CDN alternative:
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
-->