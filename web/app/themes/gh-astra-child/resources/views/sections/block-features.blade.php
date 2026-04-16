
@php
  $args = [
    'post_type'      => 'product',
    'posts_per_page' => -4,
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
  

  $features = new WP_Query($args);
@endphp


<section class="spa-training">
    <div class="container">

      <div class="text-center mb-5">
        <h2 class="section-title">Productos destacados</h2>
        <p class="section-subtitle">
          Quisque ac purus et mauris pharetra mollis id vel mi. Sed non imperdiet mauris.
        </p>
      </div>

      <div class="row g-4">

        @if($features->have_posts())
          @while($features->have_posts()) 
            @php $features->the_post(); @endphp

            <!-- ITEM -->
            <div class="col-lg-3 col-md-6">
              <a href="{{ get_permalink() }}" class="text-decoration-none text-dark">
                <div class="training-card">
                  {!! get_the_post_thumbnail(get_the_ID(), 'medium', ['class' => 'img-fluid']) !!}
                  <div class="card-body">
                    <h5>{{ get_the_title() }}</h5>
                    
                      {!! apply_filters('woocommerce_short_description', get_the_excerpt()) !!}
                    
                    <a href="{{ get_permalink() }}" class="btn btn-outline-success rounded-pill mt-auto">
                      Ver más
                    </a>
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
    </div>
  </section>
