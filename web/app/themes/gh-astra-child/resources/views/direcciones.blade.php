{{--
  Template Name: Direcciones Page
--}}

@php

if (!is_user_logged_in()) {
    wp_safe_redirect(home_url('/login'));
    exit;
}

$user_id = get_current_user_id();

/*
|--------------------------------------------------------------------------
| Guardar formulario
|--------------------------------------------------------------------------
*/
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['_wpnonce']) &&
    wp_verify_nonce($_POST['_wpnonce'], 'update_addresses')
) {

    $fields = [
        // Billing
        'billing_first_name',
        'billing_last_name',
        'billing_phone',
        'billing_address_1',
        'billing_city',
        'billing_postcode',
        'billing_country',

        // Shipping
        'shipping_first_name',
        'shipping_last_name',
        'shipping_address_1',
        'shipping_city',
        'shipping_postcode',
        'shipping_country',
    ];

    foreach ($fields as $field) {
        $value = isset($_POST[$field]) ? sanitize_text_field($_POST[$field]) : '';
        update_user_meta($user_id, $field, $value);
    }

    wp_safe_redirect(add_query_arg('updated', 'true', get_permalink()));
    exit;
}

/*
|--------------------------------------------------------------------------
| Helper para obtener meta seguro
|--------------------------------------------------------------------------
*/
function user_meta($key, $default = '')
{
    $value = get_user_meta(get_current_user_id(), $key, true);
    return $value !== '' ? $value : $default;
}

@endphp

@extends('layouts.app')

@section('content')

<section class="contact-hero">
    <div class="container py-5 text-light">

        {{-- Header estilo dashboard --}}
        <div class="dashboard-welcome">
            <div class="welcome-avatar">
                <i class="bi bi-geo-alt-fill"></i>
            </div>

            <div class="welcome-text">
                <h2>Direcciones</h2>
                <p>Gestiona tus direcciones de facturación y envío.</p>
            </div>
        </div>

        <div class="glass-card p-4 p-lg-5">

            @if(request()->get('updated'))
                <div class="alert alert-success rounded-4">
                    Direcciones actualizadas correctamente.
                </div>
            @endif

            <form method="POST">
                @php wp_nonce_field('update_addresses'); @endphp

                <div class="row">

                    {{-- ================= BILLING ================= --}}
                    <div class="col-12 col-lg-6 pb-2">
                        <h5 class="mb-4">Dirección de facturación</h5>

                        <div class="mb-3">
                            <label class="form-label ps-1">Nombre</label>
                            <input type="text" name="billing_first_name"
                                value="{{ user_meta('billing_first_name') }}"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label ps-1">Apellido</label>
                            <input type="text" name="billing_last_name"
                                value="{{ user_meta('billing_last_name') }}"
                                class="form-control">
                        </div>


                        <div class="mb-3">
                            <label class="form-label ps-1">Dirección</label>
                            <input type="text" name="billing_address_1"
                                value="{{ user_meta('billing_address_1') }}"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label ps-1">Ciudad</label>
                            <input type="text" name="billing_city"
                                value="{{ user_meta('billing_city') }}"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label ps-1">Código postal</label>
                            <input type="text" name="billing_postcode"
                                value="{{ user_meta('billing_postcode') }}"
                                class="form-control">
                        </div>
                        <!--
                         <div class="mb-3">
                            <label class="form-label ps-1">Teléfono (opcional)</label>
                            <input type="text" name="billing_phone"
                                value="{{ user_meta('billing_phone') }}"
                                class="form-control">
                        </div>
                        -->
                    </div>

                    {{-- ================= SHIPPING ================= --}}
                    <div class="col-12 col-lg-6">
                        <h5 class="mb-4">Dirección de envío</h5>

                        <div class="mb-3">
                            <label class="form-label ps-1">Nombre</label>
                            <input type="text" name="shipping_first_name"
                                value="{{ user_meta('shipping_first_name') }}"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label ps-1">Apellido</label>
                            <input type="text" name="shipping_last_name"
                                value="{{ user_meta('shipping_last_name') }}"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label ps-1">Dirección</label>
                            <input type="text" name="shipping_address_1"
                                value="{{ user_meta('shipping_address_1') }}"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label ps-1">Ciudad</label>
                            <input type="text" name="shipping_city"
                                value="{{ user_meta('shipping_city') }}"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label ps-1">Código postal</label>
                            <input type="text" name="shipping_postcode"
                                value="{{ user_meta('shipping_postcode') }}"
                                class="form-control">
                        </div>
                    </div>

                </div>

                <div class="pt-2 text-center">
                    <button class="btn btn-primary rounded-pill px-4">
                        Guardar cambios
                    </button>
                </div>

            </form>
        </div>

    </div>
</section>

@endsection