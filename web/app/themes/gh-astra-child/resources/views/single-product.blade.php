@extends('layouts.app')

@section('content')

@php
    global $product;
    $product_id = get_the_ID();

    $es_capacitacion = has_term(21, 'product_cat', $product_id);

    $user_id = get_current_user_id();
    $product_id = get_the_ID();

    $lo_compro = wc_customer_bought_product(
        wp_get_current_user()->user_email,
        $user_id,
        $product_id
    );
@endphp


@if($es_capacitacion && $lo_compro)

    {{-- Vista privada de capacitación --}}


    @include('woocommerce.single-mis-capacitaciones')

@else

    <div class="container py-5 text-light">

        @php
            global $post;
            $product = wc_get_product(get_the_ID());
            $attachment_ids = $product ? $product->get_gallery_image_ids() : [];
        @endphp

        <div class="row">
            {{-- Galería de imágenes --}}
            <div class="col-12">
                <h1 class="mb-3">{{ get_the_title() }}</h1>
            </div>
            <div class="col-md-6 mb-4">
                @if (has_post_thumbnail() || !empty($attachment_ids))
                    <div id="productGallery" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @php
                                $images = [];
                                if (has_post_thumbnail()) {
                                    $images[] = get_post_thumbnail_id();
                                }
                                $images = array_merge($images, $attachment_ids);
                            @endphp

                            @foreach ($images as $index => $image_id)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    {!! wp_get_attachment_image($image_id, 'large', false, ['class' => 'd-block w-100 rounded']) !!}
                                </div>
                            @endforeach
                        </div>

                        @if (count($images) > 1)
                            <button class="carousel-control-prev btn-success" type="button" data-bs-target="#productGallery" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next btn-success" type="button" data-bs-target="#productGallery" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        @endif
                    </div>
                @else
                    <img src="{{ wc_placeholder_img_src('large') }}" class="img-fluid rounded" alt="placeholder">
                @endif
            </div>

            {{-- Detalles del producto --}}
            <div class="col-md-6">
                

                

                {{-- Descripción corta --}}
                <div class="mb-3">
                    {!! apply_filters('woocommerce_short_description', $post->post_excerpt) !!}
                </div>

                {{-- Precio --}}
                <p class="h4 text-light mb-3">
                    {!! $product->get_price_html() !!}
                </p>

                {{-- Botón agregar al carrito --}}
                <div class="mb-4">
                    @php
                    $product_id = get_the_ID();
                    $add_to_cart_url = esc_url( wc_get_cart_url() );
                    $quantity = 1;
                    @endphp

                    <a href="{{ esc_url( wc_get_cart_url() ) }}?add-to-cart={{ $product_id }}&quantity={{ $quantity }}" 
                    class="btn btn-success btn-lg rounded-pill">
                    Agregar al carrito
                    </a>

                </div>

                {{-- Descripción larga --}}
                <div>
                    {!! apply_filters('the_content', get_the_content()) !!}
                </div>
            </div>
        </div>
    </div>

@endif

@endsection

