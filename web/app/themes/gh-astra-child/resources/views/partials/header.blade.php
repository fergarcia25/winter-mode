<header>   
    <nav id="mainNavbar" class="navbar navbar-expand-lg fixed-top spa-navbar px-2">
      <div class="container-fluid">
        

        <!-- LOGO -->
        <a class="navbar-brand fw-semibold" href="{{ home_url('/') }}">
          <!-- <img src="Vite::asset@asset('images/logo-sm.png')" alt="GH Concept Logo" class="logo-header"> -->
          <img src="{{ Vite::asset('resources/images/logo-sm.png') }}" alt="GH Concept Logo" class="logo-header">

          <!--GH <span class="brand-accent">Concept</span>-->
        </a>

        <!-- HAMBURGER -->
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#mobileMenu"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU DESKTOP -->
        
        <!--
        @if (has_nav_menu('primary_navigation'))
          <nav class="nav-primary" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
            {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]) !!}
          </nav>
        @endif
        -->
        <!--
        <div class="collapse navbar-collapse justify-content-center d-none d-lg-flex">
        
        <ul class="navbar-nav gap-4">
            <li class="nav-item"><a class="nav-link" href="#">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Capacitaciones</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Tienda</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Sobre nosotros</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Consultas</a></li>
          </ul>
        </div>
        -->

        @if (has_nav_menu('primary_navigation'))
        <div class="collapse navbar-collapse justify-content-center d-none d-lg-flex" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
          {!! wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'menu_class'     => 'navbar-nav gap-4',
            'container'      => false,
            'echo'           => false,
            'walker'         => new \BootstrapNavWalker(),
          ]) !!}
        </div>
      @endif


        <!-- USER MENU DESKTOP -->
        <div class="d-none d-lg-flex align-items-center gap-3">
          <!-- <a href="/login" class="nav-link small">Ingresar</a> -->
          <!-- <a href="/register" class="btn btn-outline-success btn-sm rounded-pill">Registrarse</a> -->
          @php
            $user = wp_get_current_user();
          @endphp

          @if(is_user_logged_in())

            <div class="user-menu">
                <a href="{{ home_url('/dashboard') }}" class="user-trigger">
                    <span class="user-avatar">
                        {{ strtoupper(substr($user->display_name, 0, 1)) }}
                    </span>
                    <span class="user-name d-none d-lg-inline">
                        {{ $user->display_name }}
                    </span>
                </a>

                <div class="user-dropdown">
                    <a href="{{ home_url('/dashboard') }}">Mi cuenta</a>
                    <a href="{{ home_url('/mis-capacitaciones') }}">Mis capacitaciones</a>
                    <a href="{{ home_url('/historial') }}">Historial de compras</a>
                    <!--
                    <a href="#">Consultas / Tickets</a>
                    <a href="#">Promociones</a>
                    -->
                    <a href="{{ home_url('/mis-datos') }}">Mis datos</a>
                    <a href="{{ home_url('/direcciones') }}">Mis direcciones</a>
                    <a href="{{ home_url('/cambiar-contrasena') }}">Cambiar contraseña</a>
                    
                    <div class="dropdown-divider"></div>
                    <a href="{{ home_url('/?custom_logout=1') }}" class="logout">Salir</a>
                </div>
            </div>

          @else

            <div class="auth-buttons">
                <a href="{{ home_url('/login') }}" class="btn btn-navbar rounded-pill">Ingresar</a>
                <a href="{{ home_url('/register') }}" class="btn btn-navbar btn-success rounded-pill ms-2">Crear cuenta</a>
            </div>

          @endif

            <a href="/cart" class="nav-link fs-4 -acf px-3">
              <i class="fa-solid fa-cart-shopping"></i>
            </a>
            
          </div>

          
        </div>

      </div>
    </nav>

    <!-- OFFCANVAS MOBILE -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
      <div class="offcanvas-header">
        <img src="{{ Vite::asset('resources/images/logo-sm.png') }}" alt="GH Concept Logo" class="logo-header">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
      </div>

      <div class="offcanvas-body">
        
      
        @if (has_nav_menu('primary_navigation'))
        <nav class="nav-primary" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
          {!! wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'menu_class'     => 'navbar-nav gap-4',
            'container'      => false,
            'echo'           => false,
            'walker'         => new \BootstrapNavWalker(),
          ]) !!}
        </nav>
      @endif

        <hr>

        <div class="d-flex flex-column gap-2">
          <!-- <a href="/login" class="btn btn-outline-secondary">Ingresar</a> -->
          <!-- <a href="/register" class="btn btn-success">Registrarse</a> -->


          @php
              $user_logged = is_user_logged_in();
              $current_user = wp_get_current_user();
          @endphp

          <div class="header-actions">

              @if(!$user_logged)

                  <a href="{{ home_url('/login') }}" class="btn btn-outline-light rounded-pill me-2">
                      Ingresar
                  </a>

                  <a href="{{ home_url('/register') }}" class="btn btn-success rounded-pill">
                      Registrarse
                  </a>

              @else

                  <a href="{{ home_url('/dashboard') }}" class="btn btn-dark w-100 mb-2 ff-btn-gray">
                        Dashboard - {{ $current_user->display_name }}
                  </a>
              @endif

          </div>



          
          <a href="/cart" class="btn btn-dark">
            <i class="fa-solid fa-cart-shopping me-2"></i> Carrito
          </a>
        </div>
      </div>
    </div>
  </header>