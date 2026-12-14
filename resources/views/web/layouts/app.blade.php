<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home | ShopMate</title>

    @include('web.includes.head')

</head>
<body>

    @include('web.includes.nav')


    @yield('main-content')


    <!-- ============ FOOTER ============ -->
    @include('web.includes.footer')
<!-- Our scripts -->
<script src="assets/js/products.js"></script>
<script src="assets/js/main.js"></script>

<script>
  // Home page: show first 8 as featured, last 4 as latest
  renderProducts("featuredGrid", PRODUCTS.slice(0, 8));
  renderProducts("latestGrid",   PRODUCTS.slice(8, 12));
</script>

</body>
</html>
