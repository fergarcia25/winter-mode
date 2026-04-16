{{--
  Template Name: Shop Page
--}}

@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h1 class="mb-4">Todos los productos</h1>

    @php
        // WP_Query para traer todos los productos
        $args = [
            'post_type' => 'product',
            'posts_per_page' => -1, // trae todos
            'post_status' => 'publish',
        ];
        $products = new WP_Query($args);
    @endphp

    @if ($products->have_posts())
        <div class="row">
            @while ($products->have_posts())
                @php $products->the_post(); global $product; @endphp
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        {{-- Imagen --}}
                        <a href="{{ get_permalink() }}">
                            @if (has_post_thumbnail())
                                {{ get_the_post_thumbnail(null, 'medium', ['class' => 'card-img-top']) }}
                            @else
                                <img src="{{ wc_placeholder_img_src('medium') }}" class="card-img-top" alt="placeholder">
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column">
                            {{-- Título --}}
                            <h5 class="card-title mb-2">
                                <a href="{{ get_permalink() }}" class="text-decoration-none text-dark">
                                    {{ get_the_title() }}
                                </a>
                            </h5>

                            {{-- Precio --}}
                            <p class="card-text mb-3">asd
                                {!! $product->get_price_html() !!}
                            </p>

                            {{-- Botón agregar al carrito --}}
                            <div class="mt-auto">
                                {!! do_shortcode('[add_to_cart id="' . get_the_ID() . '"]') !!}
                            </div>
                        </div>
                    </div>
                </div>
            @endwhile
        </div>
        @php wp_reset_postdata(); @endphp
    @else
        <div class="alert alert-warning">
            No hay productos publicados.
        </div>
    @endif

</div>
@endsection
