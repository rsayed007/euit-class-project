      <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
          <!--begin::Sidebar Menu-->
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
            <li class="nav-item menu-open">
              <a href="#" class="nav-link active">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>
                  Dashboard
                </p>
              </a>
              <a href="{{ route('admin.category.index')}}" class="nav-link active">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>Category</p>
              </a>
              <a href="{{ route('admin.product.index')}}" class="nav-link active">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>Product</p>
              </a>

            </li>
        </nav>
      </div>