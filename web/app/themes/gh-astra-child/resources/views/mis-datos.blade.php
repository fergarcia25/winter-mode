{{--
  Template Name: Mis datos Page
--}}

@php
  if (!is_user_logged_in()) {
      wp_redirect(home_url('/login'));
      exit;
  }

  $user = wp_get_current_user();
  $birthdate = get_user_meta($user->ID, 'birthdate', true);
@endphp

@extends('layouts.app')

@section('content')

<section class="contact-hero">
    <div class="container py-5 text-light">
    
        {{-- Header estilo dashboard --}}
        <div class="dashboard-welcome">
            <div class="welcome-avatar">
                <i class="bi bi-person-lines-fill"></i>
            </div>

            <div class="welcome-text">
                <h2>Mis datos</h2>
                <p>Actualiza tus datos correctamente.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">

                <div class="glass-card p-4 p-lg-5">

                    @if(isset($_GET['updated']))
                    <div class="alert alert-success rounded-4">
                        Datos actualizados correctamente.
                    </div>
                    @endif

                    <form method="POST" action="">
                    @php wp_nonce_field('update_user_data'); @endphp

                    <div class="mb-3">
                        <label class="form-label text-light">Nombre completo</label>
                        <input type="text" name="name" 
                        value="{{ $user->display_name }}" 
                        class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light">Email</label>
                        <input type="email" name="email" 
                        value="{{ $user->user_email }}" 
                        class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light">Fecha de nacimiento</label>
                        <input type="date" name="birthdate" 
                        value="{{ $birthdate }}" 
                        class="form-control">
                    </div>

                    <div class="pt-3 text-center">
                        <button class="btn btn-primary rounded-pill px-4">
                            Guardar cambios
                        </button>
                    </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
