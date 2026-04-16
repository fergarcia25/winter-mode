{{--
Template Name: User Dashboard
--}}

@extends('layouts.app')

@section('content')

@php
    if (!is_user_logged_in()) {
        wp_redirect(home_url('/login'));
        exit;
    }

    $user = wp_get_current_user();
    $user_id = $user->ID;
    $first_name = $user->first_name ?: $user->display_name;
    $nombre = $user->display_name;

    /* ===============================
       Saludo según horario Argentina
    =============================== */

    $timezone = new DateTimeZone('America/Argentina/Buenos_Aires');
    $date = new DateTime('now', $timezone);
    $hour = (int) $date->format('H');

    if ($hour >= 6 && $hour < 12) {
        $saludo = 'Buen día';
    } elseif ($hour >= 12 && $hour < 19) {
        $saludo = 'Buenas tardes';
    } else {
        $saludo = 'Buenas noches';
    }

    /* ===============================
       Capacitaciones compradas
    =============================== */

    $orders = wc_get_orders([
        'customer_id' => $user_id,
        'status'      => ['completed', 'processing'],
        'limit'       => -1,
    ]);

    $capacitaciones_ids = [];

    foreach ($orders as $order) {
        foreach ($order->get_items() as $item) {

            $product_id = $item->get_product_id();

            if (has_term(21, 'product_cat', $product_id)) {
                $capacitaciones_ids[] = $product_id;
            }
        }
    }

    $capacitaciones_ids = array_unique($capacitaciones_ids);
    $total_capacitaciones = count($capacitaciones_ids);

    /* ===============================
       Progreso promedio general
    =============================== */

    $suma_progreso = 0;

    foreach ($capacitaciones_ids as $product_id) {

        $total_lecciones = (int) get_post_meta($product_id, 'total_lecciones', true);
        $lecciones = (int) get_user_meta($user_id, 'progreso_' . $product_id, true);

        if ($total_lecciones > 0) {
            $suma_progreso += round(($lecciones / $total_lecciones) * 100);
        }
    }

    $progreso_promedio = $total_capacitaciones > 0
        ? round($suma_progreso / $total_capacitaciones)
        : 0;

    /* ===============================
       Tickets abiertos DEL USUARIO
    =============================== */

    $tickets_abiertos = new WP_Query([
        'post_type'  => 'ticket',
        'post_status'=> 'publish',
        'meta_query' => [
            [
                'key'     => 'usuario_id',
                'value'   => $user_id,
                'compare' => '='
            ],
            [
                'key'     => 'estado',
                'value'   => 'abierto',
                'compare' => '='
            ]
        ],
        'fields' => 'ids'
    ]);

    $total_tickets = $tickets_abiertos->found_posts;

@endphp


<div class="bg-moderm">
    <div class="container py-5 text-light">

        {{-- =========================
            Bienvenida
        ========================== --}}
        <div class="dashboard-welcome">
            <div class="welcome-avatar">
                {{ strtoupper(substr($first_name, 0, 1)) }}
            </div>

            <div class="welcome-text">
                <h2>{{ "$saludo, $nombre 👋" }}</h2>
                <p>Este es el panel de tu cuenta. Continúa donde lo dejaste.</p>
            </div>
        </div>


        {{-- =========================
            Resumen dinámico
        ========================== --}}
        <div class="dashboard-summary">

            <div class="summary-card">
                <span class="summary-number">{{ $total_capacitaciones }}</span>
                <span class="summary-label">Capacitaciones activas</span>
            </div>

            <div class="summary-card">
                <span class="summary-number">{{ $progreso_promedio }}%</span>
                <span class="summary-label">Progreso promedio</span>
            </div>

            <div class="summary-card">
                <span class="summary-number">{{ $total_tickets }}</span>
                <span class="summary-label">Tickets abiertos</span>
            </div>

        </div>


        {{-- =========================
            Accesos rápidos
        ========================== --}}
        <div class="user-dashboard">
            <div class="dashboard-grid">

                <a href="{{ home_url('/mis-capacitaciones') }}" class="dashboard-card">
                    <div class="icon-circle">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <span>Mis capacitaciones</span>
                </a>

                <a href="{{ home_url('/historial') }}" class="dashboard-card">
                    <div class="icon-circle">
                        <i class="bi bi-cart"></i>
                    </div>
                    <span>Historial de compras</span>
                </a>

                <a href="#" class="dashboard-card">
                    <div class="icon-circle">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <span>Tickets</span>
                </a>

                <a href="#" class="dashboard-card">
                    <div class="icon-circle">
                        <i class="bi bi-gift"></i>
                    </div>
                    <span>Promociones</span>
                </a>

                <div class="dashboard-divider"></div>

                <a href="{{ home_url('/mis-datos') }}" class="dashboard-card">
                    <div class="icon-circle">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <span>Mis datos</span>
                </a>

                <a href="{{ home_url('/direcciones') }}" class="dashboard-card">
                    <div class="icon-circle">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <span>Direcciones</span>
                </a>

                <a href="{{ home_url('/cambiar-contrasena') }}" class="dashboard-card">
                    <div class="icon-circle">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <span>Cambiar contraseña</span>
                </a>

                <a href="{{ home_url('/?custom_logout=1') }}" class="dashboard-card logout-card">
                    <div class="icon-circle logout-icon">
                        <i class="bi bi-box-arrow-right"></i>
                    </div>
                    <span>Salir</span>
                </a>

            </div>
        </div>

    </div>
</div>

@endsection
