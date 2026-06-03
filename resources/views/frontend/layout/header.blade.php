<header id="header @yield('navcolor')" class="header d-flex align-items-center fixed-top" >
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">Arsha</h1>
      </a>

      <nav id="navmenu" class="navmenu "   >
        <ul>
          <!-- <li><a href="#hero" class="active">Home</a></li> -->
          <li><a href="{{ route('cars') }}">Cars</a></li>
          <li><a href="#bikes">Bikes</a></li>
          <li><a href="#trucks">Trucks</a></li>
          <li class="dropdown"><a href="#"><span>Spaires</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Bike Spares</a></li>
              <li class="dropdown"><a href="{{ route('spare_parts') }}"><span>Car Spares</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Electrical</a></li>
                  <li><a href="#">Drivetrain</a></li>
                  <li><a href="#">Bodywork</a></li>
                  <li><a href="#">Interior</a></li>
                  <li><a href="#">Exterior</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#"><span>Finance</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li>
          <li><a href="#blogs">Blogs</a></li>
          <li><a href="#videos">Videos</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="#about">Sell your vehicle</a>

    </div>
  </header>