{{-- 
  Template Name: Shop Page
--}}

@extends('layouts.app')

@section('content')
<div class="container py-5 text-light">

    <h1 class="mb-5 text-center">Todos los productos</h1>

    @php
        $args = [
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'tax_query'      => [
            [
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => [21],
                'operator' => 'NOT IN',
            ],
        ],
    ];
        $products = new WP_Query($args);
    @endphp

    @if ($products->have_posts())
        <div class="row g-4">
            @while ($products->have_posts())
                @php $products->the_post(); global $product; @endphp
                <div class="col-12 col-md-6 col-lg-3"> {{-- 2 en mobile, 3 md, 4 lg --}}

                    {{-- Card del producto --}}
                    <div class="product-card h-100 shadow-sm rounded-pill overflow-hidden position-relative bg-dark">
                        <a href="{{ get_permalink(get_the_ID()) }}" class="text-decoration-none text-light d-block h-100">

                            {{-- Imagen con hover --}}
                            <div class="product-image-wrapper position-relative overflow-hidden" style="height: 250px;">
                                @php
                                    if (has_post_thumbnail(get_the_ID())) {
                                        echo get_the_post_thumbnail(get_the_ID(), 'medium', ['class' => 'w-100 h-100 product-image', 'style' => 'object-fit: cover; transition: all 0.3s ease;']);
                                    } else {
                                        echo '<img src="' . wc_placeholder_img_src('medium') . '" class="w-100 h-100 product-image" style="object-fit: cover; transition: all 0.3s ease;">';
                                    }
                                @endphp

                            </div>

                            {{-- Precio y botón --}}
                            <div class="card-body d-flex flex-column">
                                <h5 class="mb-2">{{ get_the_title() }}</h5>
                                <p class="card-text mb-3 text-light">{!! $product->get_price_html() !!}</p>

                                <span class="btn btn-outline-success rounded-pill mt-auto w-100 text-center">
                                    Ver más
                                </span>
                            </div>
                        </a>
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

<style>
/* Card hover general */
.product-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.7);
}

/* Imagen zoom y brillo al hover */
.product-image-wrapper:hover .product-image {
    transform: scale(1.1);
    filter: brightness(1.1);
}

/* Título siempre visible */
.product-title-overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    padding: 0.5rem;
    background: rgba(0,0,0,0.6);
    color: #fff;
    text-align: center;
}

/* Botón animado */
.btn-outline-success {
    transition: all 0.3s ease;
}
.btn-outline-success:hover {
    background-color: #28a745;
    color: #fff;
    border-color: #28a745;
}

/* Texto enlaces */
a.text-light:hover {
    color: #28a745;
    text-decoration: none;
}
</style>
@endsection
