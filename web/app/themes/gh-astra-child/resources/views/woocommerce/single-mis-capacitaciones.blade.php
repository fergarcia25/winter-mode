@php
    if (!is_user_logged_in()) {
        wp_redirect(home_url('/login'));
        exit;
    }

@endphp



{{-- Vista privada de capacitación --}}
<div class="bg-moderm">
    <div class="container py-5 text-light">

        <div class="row mb-4">
            <div class="col-md-9">
                <h1>{{ get_the_title() }}</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-md-9">

                <div class="training-full-content">
                    {!! the_content() !!}
                </div>

            </div>

            <div class="col-md-3">
                <div class="training-sidebar">

                    <div class="training-box">
                        <h5>Estado</h5>
                        <span class="badge bg-success">Acceso activo</span>
                    </div>

                    <div class="training-box mt-3">
                        <h5>Progreso</h5>

                        @php
                            $total_lecciones = (int) get_post_meta($product_id, 'total_lecciones', true);
                            $lecciones = (int) get_user_meta($user_id, 'progreso_' . $product_id, true);

                            $progreso = $total_lecciones > 0 
                                ? round(($lecciones / $total_lecciones) * 100)
                                : 0;
                        @endphp

                        <div class="progress">
                            <div class="progress-bar"
                                style="width: {{ $progreso }}%;">
                            </div>
                        </div>

                        <small class="text-secondary">
                            {{ $progreso }}% completado
                        </small>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

