<footer class="site-footer">

    <div class="footer-bg"></div>

    <div class="container position-relative">

        <div class="row gy-5">

            {{-- LOGO + INFO --}}
            <div class="col-12 col-lg-4">
                <div class="footer-brand">
                    <img src="{{ Vite::asset('resources/images/logo-full.png') }}" alt="Logo" class="footer-logo">

                    <p class="footer-description">
                      Elevamos el Head Spa a una experiencia sensorial, técnica y formativa, desde la conciencia, la salud y el bienestar.
                    </p>
                </div>
            </div>

            {{-- NAVEGACIÓN --}}
            <div class="col-6 col-lg-2">
                <h6 class="footer-title">Navegación</h6>
                <ul class="footer-links">
                    <li><a href="{{ home_url('/') }}">Inicio</a></li>
                    <li><a href="{{ home_url('/capacitaciones') }}">Capacitaciones</a></li>
                    <li><a href="{{ home_url('/tienda') }}">Productos</a></li>
                    <li><a href="{{ home_url('/sobre-nosotros') }}">Sobre nosotros</a></li>

                </ul>
            </div>

            {{-- INFORMACIÓN --}}
            <div class="col-6 col-lg-2">
                <h6 class="footer-title">Información</h6>
                <ul class="footer-links">
                    <li><a href="{{ home_url('/login') }}">Ingresar</a></li>
                    <li><a href="{{ home_url('/register') }}">Crear cuenta</a></li>
                    <li><a href="{{ home_url('/contacto') }}">Contacto</a></li>
                    <li><a href="{{ home_url('/terminos-y-condiciones') }}">Términos y condiciones</a></li>
                    
                    
                </ul>
            </div>

            {{-- NEWSLETTER --}}
            <div class="col-12 col-lg-4">
                <h6 class="footer-title">Suscribite</h6>
<!--
                <p class="footer-newsletter-text">
                    Recibí novedades y promociones exclusivas.
                </p>
-->

                <form class="footer-newsletter">
                    <input type="email" placeholder="E-mail" required>
                    <button type="submit">
                        Suscribirme
                    </button>
                </form>

                {{-- Redes --}}
                <div class="footer-social">
                    <a href="#" target="_blank"><i class="bi bi-instagram"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-facebook"></i></a>
                    <a href="#" target="_blank"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

        </div>

        {{-- Divider --}}
        <div class="footer-divider"></div>

        {{-- Bottom --}}
        <div class="footer-bottom">
            <span>
                © {{ date('Y') }} {{ get_bloginfo('name') }}. Todos los derechos reservados.
            </span>

            <a href="https://www.estudiochento.com" target="_blank" class="footer-author">
                by Estudio Chento
            </a>
        </div>


        {{-- Whatsapp button --}}

        <div>
          <button class="btn btn-primary btn-whatsapp"><i class="fa-brands fa-whatsapp fs-2"> </i></button>
        </div>


    </div>
</footer>