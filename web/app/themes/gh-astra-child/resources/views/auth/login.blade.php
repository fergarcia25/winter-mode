{{-- 
Template Name: Login Page 
--}}

@extends('layouts.app')

@section('content')

<section class="contact-hero">
    <div class="container py-5 text-light">
    
        <div class="mb-5 text-center">
            <h1 class="contact-title my-4">Ingresar</h1>
            <p class="contact-subtitle mt-3">
                Bienvenido de nuevo, por favor ingresa tus datos para acceder a tu cuenta.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="glass-card p-4 p-lg-5">

                    <form method="POST">
                        @php wp_nonce_field('custom_login'); @endphp

                        <div class="mb-3">
                            <div class="ff-el-input--label pb-1 ps-1">
                                <label for="ff_1_input_text" aria-label="email">Email</label>
                            </div>
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <div class="ff-el-input--label pb-1 ps-1">
                                <label for="ff_1_input_text" aria-label="password">Contraseña</label>
                            </div>
                            <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                        </div>
                        <div class="text-center pt-2">
                            <button class="btn btn-dark rounded-pill">
                                Ingresar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
