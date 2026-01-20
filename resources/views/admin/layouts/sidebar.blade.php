<aside class="left-sidebar" style="background-color: lightgray">
  <!-- Sidebar scroll-->
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="{{ url('/') }}" class="text-nowrap logo-img d-flex align-items-center gap-2 text-decoration-none">
        <img src="{{asset('template-admin/src/assets/images/logos/logo1.png')}}" width="200" alt="" />        
      </a>
      <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
        <i class="ti ti-x fs-8"></i>
      </div>
    </div>
    <!-- Sidebar navigation-->
    <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
      <ul id="sidebarnav">
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
          <span class="hide-menu">Home</span>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{ url('/') }}" aria-expanded="false">
            <span>
              <i class="ti ti-layout-dashboard"></i>
            </span>
            <span class="hide-menu">Dashboard</span>
          </a>
        </li>
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
          <span class="hide-menu">SISTEM PIKET</span>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{ route('jadwal.index') }}" aria-expanded="false">
            <span>
              <i class="ti ti-table"></i>
            </span>
            <span class="hide-menu">Jadwal Piket</span>
          </a>
        </li>
        @if(auth()->check() && auth()->user()->isAdmin())
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
          <span class="hide-menu">ADMIN MANAGEMENT</span>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{ route('siswa.index') }}" aria-expanded="false">
            <span>
              <i class="ti ti-users"></i>
            </span>
            <span class="hide-menu">Data Siswa</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{ route('alat.index') }}" aria-expanded="false">
            <span>
              <i class="ti ti-tool"></i>
            </span>
            <span class="hide-menu">Data Alat</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{ route('pekerjaan.index') }}" aria-expanded="false">
            <span>
              <i class="ti ti-briefcase"></i>
            </span>
            <span class="hide-menu">Data Pekerjaan</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link" href="{{ route('hari.index') }}" aria-expanded="false">
            <span>
              <i class="ti ti-calendar"></i>
            </span>
            <span class="hide-menu">Data Hari</span>
          </a>
        </li>
        @endif
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
          <span class="hide-menu">AUTH</span>
        </li>
        @guest
          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('login') }}" aria-expanded="false">
              <span>
                <i class="ti ti-login"></i>
              </span>
              <span class="hide-menu">Login</span>
            </a>
          </li>
        @else
          <li class="sidebar-item">
            <a class="sidebar-link" href="#"
              onclick="event.preventDefault(); document.getElementById('logout-form').submit();" aria-expanded="false">
              <span>
                <i class="ti ti-logout"></i>
              </span>
              <span class="hide-menu">Logout</span>
            </a>
          </li>
        @endguest
      </ul>
    </nav>
    <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>