{{--
Template Name: Mis Capacitaciones Page
--}}

@extends('layouts.app')

@section('content')

@php
    if (!is_user_logged_in()) {
        wp_redirect(home_url('/login'));
        exit;
    }

    $user_id = get_current_user_id();

    // Obtener órdenes del usuario
    $orders = wc_get_orders([
        'customer_id' => $user_id,
        'status'      => ['completed', 'processing'],
        'limit'       => -1,
    ]);

    $productos_ids = [];

    foreach ($orders as $order) {
        foreach ($order->get_items() as $item) {

            $product_id = $item->get_product_id();

            // Solo categoría 21 (Capacitaciones)
            if (has_term(21, 'product_cat', $product_id)) {
                $productos_ids[] = $product_id;
            }
        }
    }

    $productos_ids = array_unique($productos_ids);

    // Query solo si tiene productos
    if (!empty($productos_ids)) {
        $trainings = new WP_Query([
            'post_type' => 'product',
            'post__in'  => $productos_ids,
            'orderby'   => 'post__in'
        ]);
    }
@endphp


<div class="bg-moderm">
  <div class="container py-5 text-light">

    {{-- Header estilo dashboard --}}
    <div class="dashboard-welcome">
        <div class="welcome-avatar">
            <i class="bi bi-mortarboard"></i>
        </div>

        <div class="welcome-text">
            <h2>Mis capacitaciones</h2>
            <p>Aquí encontrarás todas las capacitaciones que has adquirido.</p>
        </div>
    </div>

    <div class="row g-4">

    @if(!empty($productos_ids) && $trainings->have_posts())

      @while($trainings->have_posts()) 
        @php $trainings->the_post(); @endphp

        <div class="col-md-4">
            <a href="{{ get_permalink() }}" class="text-decoration-none">
                <div class="training-card h-100">

                    {!! get_the_post_thumbnail(get_the_ID(), 'medium', ['class' => 'img-fluid']) !!}
                
                    <div class="card-body d-flex flex-column">

                        <h5>{{ get_the_title() }}</h5>

                        <p>
                            {{ get_the_excerpt() }}
                        </p>

                        <a href="{{ get_permalink() }}" class="btn btn-outline-success rounded-pill mt-auto">
                            Comenzar
                        </a>

                    </div>

                </div>
            </a>
        </div>

      @endwhile

      @php wp_reset_postdata(); @endphp

    @else
      <div class="col-12 text-center">
        <div class="alert alert-info rounded-4">
            <span class="text-light">Aún no hay capacitaciones en tu cuenta. <br>
            Podrás ver y acceder a todas ellas una vez realizada la compra.</span>
        </div>
        <div class="py-3">
            <a href="{{ home_url('/shop') }}" class="btn btn-dark rounded-pill">
                Ver capacitaciones disponibles
            </a>
        </div>
      </div>
    @endif

    </div>

  </div>
</div>

@endsection
