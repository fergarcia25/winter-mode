<div class="card h-100 product-card">

  <a href="{{ get_permalink() }}">
    {!! woocommerce_get_product_thumbnail() !!}
  </a>

  <div class="card-body text-center">

    <h5 class="card-title">
      <a href="{{ get_permalink() }}">
        {{ get_the_title() }}
      </a>
    </h5>

    <div class="price mb-3">
      {!! wc_get_product(get_the_ID())->get_price_html() !!}
    </div>

    {!! woocommerce_template_loop_add_to_cart() !!}

  </div>

</div>
