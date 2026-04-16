<pre>
{{ var_dump(have_posts()) }}
</pre>

@extends('layouts.app')

@section('content')

  <div class="container py-5">

    <h1 class="mb-4">
      {{ woocommerce_page_title(false) }}
    </h1>

    @php do_action('woocommerce_before_main_content') @endphp

    @if (woocommerce_product_loop())
      @php do_action('woocommerce_before_shop_loop') @endphp

      <div class="row">
        @while (have_posts())
          @php the_post() @endphp
          <div class="col-md-4 mb-4">
            @php wc_get_template_part('content', 'product') @endphp
          </div>
        @endwhile
      </div>

      @php do_action('woocommerce_after_shop_loop') @endphp
    @else
      @php do_action('woocommerce_no_products_found') @endphp
    @endif

    @php do_action('woocommerce_after_main_content') @endphp

  </div>
@endsection
