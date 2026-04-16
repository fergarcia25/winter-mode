@php
$logo = get_field('hero_logo');
$title = get_field('hero_title');
$text = get_field('hero_text');
$button = get_field('hero_button_link');
$image = get_field('hero_image');
@endphp


<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center">
                @if($logo)
                    <img src="{{ $logo['url'] }}" alt="{{ $logo['alt'] }}" class="hero-logo pb-5">
                @endif
                <div class="hero-content">
                    <h1>{{ $title }}</h1>
                    <p>{{ $text }}</p>
                </div>
                @if($button)
                    <a href="{{ $button['url'] }}" class="btn btn-primary">
                    {{ $button['title'] }}
                    </a>
                @endif
            </div>

            <div class="col-lg-6">
                @if($image)
                <div class="radial-fade">
                    <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" class="img-fluid">
                </div>
                @endif
            </div>
        </div>
    </div>
</section>