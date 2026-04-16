{{--
  Template Name: About us Page
--}}

@php
$about_us_title = get_field('about_us_title');
$first_text = get_field('first_text');
$first_button = get_field('first_button');
$first_image = get_field('first_image');
$second_text = get_field('second_text');
$second_button = get_field('second_button');
$second_image = get_field('second_image');
@endphp

@extends('layouts.app')

@section('content')


<section class="about-us">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-12 text-center text-light mb-2">
                
                    <h1>{{ $about_us_title }}</h1>
            </div>

            <div class="col-lg-4">
                @if($first_image)
                     <div class="radial-fade">
                        <img src="{{ $first_image['url'] }}" alt="{{ $first_image['alt'] }}" class="img-fluid">
                    </div>
                @endif
            </div>
            <div class="col-lg-8">
                <div class="text-light py-2">
                    <p>{!! apply_filters('woocommerce_short_description',  $first_text) !!}</p>
                </div>
                @if($first_button)
                    <a href="{{ $first_button['url'] }}" class="btn btn-dark rounded-pill mb-4 w-100">
                    {{ $first_button['title'] }}
                    </a>
                @endif
            </div>

            
            <div class="col-lg-8">
                <div class="text-light py-2">
                    <p>{!! apply_filters('woocommerce_short_description',  $second_text) !!}</p>
                </div>
                @if($second_button)
                    <a href="{{ $second_button['url'] }}" class="btn btn-dark rounded-pill mb-4 w-100">
                    {{ $second_button['title'] }}
                    </a>
                @endif
            </div>
            <div class="col-lg-4">
                @if($second_image)
                     <div class="radial-fade">
                        <img src="{{ $second_image['url'] }}" alt="{{ $second_image['alt'] }}" class="img-fluid">
                    </div>
                @endif
            </div>

            
        </div>
    </div>
</section>

<div class="container py-5">
  <button class="btn btn-primary btn-whatsapp">Escribinos <i class="fa-brands fa-whatsapp fs-2 ps-2"> </i></button>
</div>



@endsection
