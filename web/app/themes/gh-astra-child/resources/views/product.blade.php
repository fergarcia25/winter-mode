@extends('layouts.app')

@section('content')
<div class="container py-5">

    @php global $product; @endphp

    <div class="row">
        {{-- Galería de imágenes --}}
        <div class="col-md-6 mb-4">
            @php
                $attachment_ids = $product->get_gallery_image_ids();
            @endphp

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
                                {!! wp_get_attachment_image($image_id, 'large', false, ['class' => 'd-block w-100']) !!}
                            </div>
                        @endforeach
                    </div>
                    @if (count($images) > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productGallery" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productGallery" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @else
                <img src="{{ wc_placeholder_img_src('large') }}" class="img-fluid" alt="placeholder">
            @endif
        </div>

        {{-- Detalles del producto --}}
        <div class="col-md-6">
            <h1 class="mb-3">{{ get_the_title() }}</h1>

            {{-- Precio --}}
            <p class="h4 text-success mb-3">
                {!! $product->get_price_html() !!}
            </p>

            {{-- Descripción corta --}}
            <div class="mb-3">
                {!! apply_filters('woocommerce_short_description', $post->post_excerpt) !!}
            </div>

            {{-- Formulario de variaciones / agregar al carrito --}}
            <div class="mb-4">
                {!! do_shortcode('[add_to_cart id="' . get_the_ID() . '"]') !!}
            </div>

            {{-- Descripción larga --}}
            <div>
                {!! apply_filters('the_content', get_the_content()) !!}
            </div>
        </div>
    </div>

</div>
@endsection
