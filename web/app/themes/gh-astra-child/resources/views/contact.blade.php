{{--
  Template Name: Contact Page
--}}

@php
$contact_title = get_field('contact_title');
$contact_text = get_field('contact_text');
$contact_form_shortcode = get_field('contact_form_shortcode');
$contact_image = get_field('contact_image');
@endphp


@extends('layouts.app')

@section('content')

<section class="contact-hero">
    <div class="container py-5">

        <div class="text-center mb-5">
            <h1 class="contact-title">
                {{ $contact_title ?? 'Hablemos' }}
            </h1>

            @if($contact_text)
                <p class="contact-subtitle mt-3">
                    {{ $contact_text }}
                </p>
            @endif
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="glass-card p-4 p-lg-5">

                    {!! do_shortcode($contact_form_shortcode) !!}

                </div>

            </div>
        </div>

    </div>
</section>

@endsection
