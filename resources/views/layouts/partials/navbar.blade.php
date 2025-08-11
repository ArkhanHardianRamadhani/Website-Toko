<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom py-3" style="background-color: #fff">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <!-- Left Search Form -->
      <form class="navbar-form nav-search d-none d-lg-flex p-0">
        <div class="input-group">
          <div class="input-group-prepend">
            <button type="submit" class="btn btn-search pe-1">
              <i class="fa fa-search search-icon"></i>
            </button>
          </div>
          <input type="text" placeholder="Search ..." class="form-control" />
        </div>
      </form>
  
      <!-- Right Navbar Icons and User -->
      <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
        <!-- User Icon -->
        <li class="nav-item topbar-user hidden-caret">
          <a class="dropdown-toggle profile-pic d-flex align-items-center" data-bs-toggle="dropdown" href="#">
            <i class="fa fa-user-circle fa-2x me-2"></i>
            <span class="profile-username">
              <span class="op-7">Hi,</span>
              <span class="fw-bold">{{ Auth::user()->name }}</span>
            </span>
          </a>
        </li>
  
        <!-- Logout Button -->
        <li class="nav-item ms-3">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-dark">
              Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </nav>
  