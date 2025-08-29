{{-- New sidebar start from here --}}
<nav class="sidebar">
    <div class="logo d-flex justify-content-between">
        <a class="large_logo" href="#"><img src="{{asset('img/trueweddingplanners.png')}}" alt=""></a>
        <a class="small_logo" href="#"><img src="{{asset('img/mini_logo.png')}}" alt=""></a>
        <div class="sidebar_close_icon d-lg-none">
            <i class="ti-close"></i>
        </div>
    </div>
    <ul id="sidebar_menu">
        {{-- Users --}}
        <li class="{{ request()->routeIs('admin.users', 'admin.add.user') ? 'mm-active' : '' }}">
            <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.users', 'admin.add.user') ? 'true' : 'false' }}">
              <div class="nav_icon_small">
                <img src="{{asset('img/menu-icon/5.svg')}}" alt="">
              </div>
              <div class="nav_title">
                <span>Users</span>
              </div>
            </a>
            <ul class="mm-collapse {{ request()->routeIs('admin.users', 'admin.add.user') ? 'mm-show' : '' }}">
              <li><a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">Users List</a></li>
              <li><a href="{{ route('admin.add.user') }}" class="{{ request()->routeIs('admin.add.user') ? 'active' : '' }}">Add New User</a></li>
            </ul>
        </li>

        {{-- Blogs --}}
        <li class="{{ request()->routeIs('admin.blogs.*') ? 'mm-active' : '' }}">
            <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.blogs.*') ? 'true' : 'false' }}">
              <div class="nav_icon_small">
                  <img src="{{ asset('img/menu-icon/11.svg') }}" alt="">
              </div>
              <div class="nav_title">
                  <span>Blogs Management</span>
              </div>
            </a>
            <ul class="mm-collapse {{ request()->routeIs('admin.blogs.*') ? 'mm-show' : '' }}">
              <li><a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.index') ? 'active' : '' }}">Blogs List</a></li>
              <li><a href="{{ route('admin.blogs.create') }}" class="{{ request()->routeIs('admin.blogs.create') ? 'active' : '' }}">Add Blog</a></li>
            </ul>
        </li>

        {{-- Gallery --}}
        <li class="{{ request()->routeIs('admin.gallery.*') ? 'mm-active' : '' }}">
            <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
              <div class="nav_icon_small">
                <img src="{{ asset('img/photo_library.svg') }}" alt="">
              </div>
              <div class="nav_title">
                <span>Gallery</span>
              </div>
            </a>
        </li>

        {{-- Vendor categories --}}
        <li class="{{ request()->routeIs('admin.categories.*') ? 'mm-active' : '' }}">
            <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.categories.*') ? 'true' : 'false' }}">
              <div class="nav_icon_small">
                  <img src="{{ asset('img/menu-icon/6.svg') }}" alt="">
              </div>
              <div class="nav_title">
                  <span>Vendor Categories</span>
              </div>
            </a>
            <ul class="mm-collapse {{ request()->routeIs('admin.categories.*') ? 'mm-show' : '' }}">
              <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">Categories</a></li>
              <li><a href="{{ route('admin.categories.create') }}" class="{{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">Add Category</a></li>
            </ul>
        </li>
    </ul>
</nav>
{{-- New sidebar end here --}}