<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <span class="brand-text font-weight-light">{{ auth()->user()->fname }} {{ auth()->user()->lname }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('assets/img/user5-128x128.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                @auth
                    <a href="#"
                        class="d-block">{{ auth()->user()->name ?? (auth()->user()->email ?? __('User')) }}</a>
                @else
                    <a href="#" class="d-block">{{ __('Guest') }}</a>
                @endauth

            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                    aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
       with font-awesome or any other icon font library -->
                <li class="nav-item ">
                    <a href="{{ route('dashboard') }}" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <strong>
                            {{ __('admin_sidebar.Dashboard') }}
                            <i class="right fas fa-angle-left"></i>
                        </strong>
                    </a>

                </li>
                <li class="nav-item ">
                    <a href="{{ route('categories.index') }}" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <strong>
                            {{ __('admin_sidebar.Categories') }}
                            <i class="right fas fa-angle-left"></i>
                        </strong>
                    </a>

                </li>
                <li class="nav-item ">
                    <a href="{{ route('proudects.index') }}" class="nav-link ">
                        <strong>
                            {{ __('admin_sidebar.Products') }}
                            <i class="right fas fa-angle-left"></i>
                        </strong>
                    </a>

                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
