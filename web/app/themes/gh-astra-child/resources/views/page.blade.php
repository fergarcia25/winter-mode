{{--
  Template Name: Simple Page
--}}

@extends('layouts.app')

@section('content')
<div class="container py-5">
  <div class="text-white">

      <div class="row">
        @while(have_posts()) @php(the_post())

        {{-- Galería de imágenes --}}
        <div class="col-12">
             @include('partials.page-header')
        </div>
        <div class="col-md-12 my-2">
             @includeFirst(['partials.content-page', 'partials.content'])
        </div>
        @endwhile
      </div>

  </div>
</div>
@endsection
