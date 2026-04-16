{{--
  Template Name: Training Page
--}}

@extends('layouts.app')

@section('content')

<div class="bg-moderm">
<section class="container py-5 text-light">

  <h1 class="mb-5 text-center">Capacitaciones</h1>
  <div class="row g-4">

    @php
      $args = [
        'post_type' => 'product',
        'posts_per_page' => -1,
        'tax_query' => [
          [
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => 21,
          ],
        ],
      ];

      $trainings = new WP_Query($args);
    @endphp

    @if($trainings->have_posts())
      @while($trainings->have_posts()) 
        @php $trainings->the_post(); global $product; @endphp

        <div class="col-md-4">
            <a href="{{ get_permalink() }}" class="text-decoration-none">
                <div class="training-card h-100">

                    {!! get_the_post_thumbnail(get_the_ID(), 'medium', ['class' => 'img-fluid']) !!}
                

                    <div class="card-body  d-flex flex-column">
                      <h5>{{ get_the_title() }}</h5>

                      {{-- Precio --}}
                      <span class="price text-light mb-3">
                          {!! $product->get_price_html() !!}
                      </span>
                      
                        {!! apply_filters('woocommerce_short_description', get_the_excerpt()) !!}
                      <!--
                      <a href="{{ get_permalink() }}" class="btn btn-outline-success rounded-pill mt-auto">
                        Ver más
                      </a>
                      -->
                    </div>

                </div>
            </a>
        </div>
        

      @endwhile

      @php wp_reset_postdata(); @endphp
    @else
      <p>No hay capacitaciones disponibles.</p>
    @endif

  </div>

</section>
</div>
@endsection
