{{--
  Template Name: Historial Compras Page
--}}

@php
  if (!is_user_logged_in()) {
      wp_redirect(home_url('/login'));
      exit;
  }

  $current_user = wp_get_current_user();

  $orders = wc_get_orders([
      'customer_id' => $current_user->ID,
      'status' => ['wc-completed', 'wc-processing', 'wc-on-hold'],
      'limit' => -1,
      'orderby' => 'date',
      'order' => 'DESC',
  ]);
@endphp

@extends('layouts.app')

@section('content')

<section class="contact-hero">
    <div class="container py-5 text-light">
    
        {{-- Header estilo dashboard --}}
        <div class="dashboard-welcome">
            <div class="welcome-avatar">
                <i class="bi bi-cart"></i>
            </div>

            <div class="welcome-text">
                <h2>Historial de compras</h2>
                <p>Aquí encontrarás todas los productos que has adquirido.</p>
            </div>
        </div>

        <div class="">

            @if(empty($orders))
                <div class="alert alert-info rounded-4">
                    Aún no tenés compras registradas.
                </div>
            @else

                <div class="row g-4">

                @foreach($orders as $order)
                    @foreach($order->get_items() as $item)

                        @php
                            $product = $item->get_product();
                            $image = $product ? $product->get_image([150,150]) : '';
                        @endphp

                        <div class="col-md-12 col-lg-6">
                            <div class="purchase-card p-4">
                                <h4 class="mb-2">
                                    {{ $item->get_name() }}
                                </h4>
                                <div class="d-flex gap-3">
                                    <div class="purchase-image">
                                        {!! $image !!}
                                    </div>

                                    <div class="flex-grow-1">
                                        @php
                                            $status = $order->get_status();

                                            $status_map = [
                                                'completed' => [
                                                    'class' => 'badge-soft-success',
                                                    'icon'  => '✔',
                                                    'fill' => '#fff',
                                                ],
                                                'processing' => [
                                                    'class' => 'badge-soft-primary',
                                                    'icon'  => '⏳'
                                                ],
                                                'on-hold' => [
                                                    'class' => 'badge-soft-warning',
                                                    'icon'  => '⏸'
                                                ],
                                                'pending' => [
                                                    'class' => 'badge-soft-dark',
                                                    'icon'  => '🕒'
                                                ],
                                                'cancelled' => [
                                                    'class' => 'badge-soft-danger',
                                                    'icon'  => '✖'
                                                ],
                                                'refunded' => [
                                                    'class' => 'badge-soft-info',
                                                    'icon'  => '↩'
                                                ],
                                                'failed' => [
                                                    'class' => 'badge-soft-danger',
                                                    'icon'  => '⚠'
                                                ],
                                            ];

                                            $status_data = $status_map[$status] ?? [
                                                'class' => 'badge-soft-dark',
                                                'icon'  => '•'
                                            ];
                                            @endphp

                                        <div class="mb-2">
                                            <span class="badge {{ $status_data['class'] }}">
                                                
                                                {{ wc_get_order_status_name($status) }}
                                            </span>
                                        </div>

                                        <p class="mb-1 small text-light">
                                            N° de orden: {{ $order->get_order_number() }}
                                        </p>

                                        <p class="mb-1 small text-light">
                                            Fecha: {{ $order->get_date_created()->date('d/m/Y') }}
                                        </p>


                                        <p class="mb-2 fw-semibold">
                                        Total: {!! wc_price($order->get_total()) !!}

                                        </p>

                                        <a href="{{ $order->get_view_order_url() }}"
                                        class="btn ff-btn-sm btn-dark rounded-pill">
                                        Ver detalle
                                        </a>

                                    </div>
                                </div>

                            </div>
                        </div>

                    @endforeach
                @endforeach

                </div>


            @endif

        </div>

    </div>
</section>

@endsection
