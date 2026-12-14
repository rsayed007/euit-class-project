@extends('web.layouts.app')

<!-- ============ PAGE HEADER ============ -->
<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">Shop</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small"><li class="breadcrumb-item"><a href="index.html">Home</a></li><li class="breadcrumb-item active">Shop</li></ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- ============ SIDEBAR FILTERS ============ -->
      <aside class="col-lg-3">
        <div class="border rounded-3 p-3 mb-4">
          <h6 class="fw-bold mb-3">Categories</h6>
          <div class="d-grid gap-2">
            <div class="form-check">
              <input class="form-check-input filter-cat" type="checkbox" value="men" id="cat-men">
              <label class="form-check-label" for="cat-men">Men</label>
            </div>
            <div class="form-check">
              <input class="form-check-input filter-cat" type="checkbox" value="women" id="cat-women">
              <label class="form-check-label" for="cat-women">Women</label>
            </div>
            <div class="form-check">
              <input class="form-check-input filter-cat" type="checkbox" value="shoes" id="cat-shoes">
              <label class="form-check-label" for="cat-shoes">Shoes</label>
            </div>
            <div class="form-check">
              <input class="form-check-input filter-cat" type="checkbox" value="bags" id="cat-bags">
              <label class="form-check-label" for="cat-bags">Bags</label>
            </div>
            <div class="form-check">
              <input class="form-check-input filter-cat" type="checkbox" value="gadget" id="cat-gadget">
              <label class="form-check-label" for="cat-gadget">Gadgets</label>
            </div>
          </div>
        </div>

        <div class="border rounded-3 p-3 mb-4">
          <h6 class="fw-bold mb-3">Max Price</h6>
          <input type="range" class="form-range" id="priceRange" min="0" max="700" step="10" value="700">
          <div class="d-flex justify-content-between small text-muted">
            <span>$0</span><span id="priceLabel">$700</span>
          </div>
        </div>

        <div class="border rounded-3 p-3 mb-4">
          <h6 class="fw-bold mb-3">Brand</h6>
          <div class="d-grid gap-2">
            <div class="form-check">
              <input class="form-check-input filter-brand" type="checkbox" value="Urban" id="b1">
              <label class="form-check-label" for="b1">Urban</label>
            </div>
            <div class="form-check">
              <input class="form-check-input filter-brand" type="checkbox" value="Stride" id="b2">
              <label class="form-check-label" for="b2">Stride</label>
            </div>
            <div class="form-check">
              <input class="form-check-input filter-brand" type="checkbox" value="Luxa" id="b3">
              <label class="form-check-label" for="b3">Luxa</label>
            </div>
            <div class="form-check">
              <input class="form-check-input filter-brand" type="checkbox" value="Techy" id="b4">
              <label class="form-check-label" for="b4">Techy</label>
            </div>
          </div>
        </div>

        <button class="btn btn-outline-secondary w-100" onclick="clearFilters()">
          <i class="bi bi-x-circle me-1"></i> Clear Filters
        </button>
      </aside>

      <!-- ============ PRODUCT GRID ============ -->
      <div class="col-lg-9">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
          <span class="text-muted small"><span id="resultCount">0</span> products found</span>
          <select class="form-select form-select-sm w-auto" id="sortBy">
            <option value="default">Sort by: Default</option>
            <option value="low">Price: Low to High</option>
            <option value="high">Price: High to Low</option>
            <option value="rating">Top Rated</option>
            <option value="name">Name A-Z</option>
          </select>
        </div>

        <div class="row g-4" id="shopGrid"></div>

        <!-- pagination (static demo) -->
        <nav class="mt-5">
          <ul class="pagination justify-content-center">
            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</section>




<script>
  /* ---------- Shop page filtering ---------- */
  const params   = new URLSearchParams(location.search);
  const urlCat   = params.get("cat");
  const urlQuery = (params.get("q") || "").toLowerCase();

  // if a category came from the URL, tick that checkbox
  if (urlCat) {
    const box = document.querySelector('.filter-cat[value="' + urlCat + '"]');
    if (box) box.checked = true;
  }

  function applyFilters() {
    const cats   = [...document.querySelectorAll(".filter-cat:checked")].map(c => c.value);
    const brands = [...document.querySelectorAll(".filter-brand:checked")].map(c => c.value);
    const maxPrice = Number(document.getElementById("priceRange").value);
    const sort   = document.getElementById("sortBy").value;

    let list = PRODUCTS.filter(p => {
      const okCat   = cats.length   === 0 || cats.includes(p.category);
      const okBrand = brands.length === 0 || brands.includes(p.brand);
      const okPrice = p.price <= maxPrice;
      const okQuery = !urlQuery || p.name.toLowerCase().includes(urlQuery);
      return okCat && okBrand && okPrice && okQuery;
    });

    if (sort === "low")    list.sort((a, b) => a.price - b.price);
    if (sort === "high")   list.sort((a, b) => b.price - a.price);
    if (sort === "rating") list.sort((a, b) => b.rating - a.rating);
    if (sort === "name")   list.sort((a, b) => a.name.localeCompare(b.name));

    renderProducts("shopGrid", list);
    document.getElementById("resultCount").textContent = list.length;
  }

  function clearFilters() {
    document.querySelectorAll(".filter-cat, .filter-brand").forEach(c => c.checked = false);
    document.getElementById("priceRange").value = 700;
    document.getElementById("priceLabel").textContent = "$700";
    document.getElementById("sortBy").value = "default";
    applyFilters();
  }

  document.querySelectorAll(".filter-cat, .filter-brand").forEach(c => c.addEventListener("change", applyFilters));
  document.getElementById("sortBy").addEventListener("change", applyFilters);
  document.getElementById("priceRange").addEventListener("input", function () {
    document.getElementById("priceLabel").textContent = "$" + this.value;
    applyFilters();
  });

  applyFilters();
</script>

