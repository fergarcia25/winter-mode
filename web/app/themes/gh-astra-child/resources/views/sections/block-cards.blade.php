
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


<section class="spa-training">
    <div class="container">

      <div class="text-center mb-5">
        <h2 class="section-title">Capacitaciones especializadas</h2>
        <p class="section-subtitle">
          Elevamos el Head Spa a una experiencia sensorial, técnica y formativa, desde la conciencia, la salud y el bienestar.
        </p>
      </div>

      <div class="row g-4">

        @if($trainings->have_posts())
          @while($trainings->have_posts()) 
            @php $trainings->the_post(); @endphp

            <!-- ITEM -->
            <div class="col-md-4">
              <a href="{{ get_permalink() }}" class="text-decoration-none text-dark">
                <div class="training-card">
                  {!! get_the_post_thumbnail(get_the_ID(), 'medium', ['class' => 'img-fluid']) !!}
                  <div class="card-body">
                    <h5>{{ get_the_title() }}</h5>
                    <p>
                      {{ get_the_excerpt() }}
                    </p>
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
