{{-- 
Template Name: Register Page 
--}}

@extends('layouts.app')

@section('content')

<section class="contact-hero">
    <div class="container py-5 text-light">
    
        <div class="mb-5 text-center">
            <h1 class="contact-title my-4">Registrate</h1>
            <p class="contact-subtitle mt-3">
                Completa tus datos para crear tu cuenta y disfruta de los beneficios exclusivos.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="glass-card p-4 p-lg-5">
                    @if(session('register_error'))
                        <div class="alert alert-danger">
                            {{ session('register_error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ get_permalink() }}">
                        @php wp_nonce_field('custom_register'); @endphp

                        <div class="mb-3">
                            <div class="ff-el-input--label pb-1 ps-1">
                                <label for="ff_1_input_text" aria-label="email">Nombre y Apellido</label>
                            </div>
                            <input type="text" name="name" class="form-control" placeholder="Nombre completo" required>
                        </div>

                        <div class="mb-3">
                            <div class="ff-el-input--label pb-1 ps-1">
                                <label for="ff_1_input_text" aria-label="email">Email</label>
                            </div>
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <div class="ff-el-input--label pb-1 ps-1">
                                <label for="ff_1_input_text" aria-label="birthdate">Fecha de nacimiento</label>
                            </div>
                            <input type="date" name="birthdate" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <div class="ff-el-input--label pb-1 ps-1">
                                <label for="ff_1_input_text" aria-label="pass">Contraseña</label>
                            </div>
                            <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                        </div>
                        <div class="text-center mb-3">
                            <small class="">Al registrarte, aceptas nuestros <a href="#" class="text-light text-decoration-none">Términos y Condiciones</a></small>
                        </div>
                        <div class="text-center pt-2">
                            <button class="btn btn-success rounded-pill">
                            Registrarme
                        </button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
