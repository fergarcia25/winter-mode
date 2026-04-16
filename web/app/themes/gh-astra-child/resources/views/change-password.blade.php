{{--
  Template Name: Change password Page
--}}

@php
  if (!is_user_logged_in()) {
      wp_redirect(home_url('/login'));
      exit;
  }
@endphp

@extends('layouts.app')

@section('content')

<section class="contact-hero">
    <div class="container py-5 text-light">
    
        {{-- Header estilo dashboard --}}
        <div class="dashboard-welcome">
            <div class="welcome-avatar">
                <i class="bi bi-shield-lock"></i>
            </div>

            <div class="welcome-text">
                <h2>Cambiar contraseña</h2>
                <p>Para actualizar tu contraseña completa el siguiente formulario</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">

                <div class="glass-card p-4 p-lg-5">

                    @php
                        $error = get_query_var('error_msg');
                        $success = get_query_var('success_msg');
                    @endphp

                    @if($error)
                        <div class="alert alert-danger rounded-4 mb-4">
                            {{ $error }}
                        </div>
                    @endif

                    @if($success)
                        <div class="alert alert-success rounded-4 mb-4">
                            {{ $success }}
                        </div>
                    @endif


                    <form method="POST" action="">
                        @php wp_nonce_field('change_password_action'); @endphp

                        <div class="mb-3">
                            <label class="form-label text-light">Contraseña actual</label>
                            <div class="password-wrapper">
                                <input type="password" name="current_password" class="form-control password-field" autocomplete="off" required>
                                <span class="toggle-password">👁</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Nueva contraseña</label>
                            <div class="password-wrapper">
                                <input type="password" name="new_password" id="new_password" class="form-control password-field" required>
                                <span class="toggle-password">👁</span>
                            </div>
                            <div class="password-strength mt-2">
                                <div class="strength-bar"></div>
                            </div>
                            <small id="strength-text"></small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-light">Confirmar nueva contraseña</label>
                            <div class="password-wrapper">
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control password-field" required>
                                <span class="toggle-password">👁</span>
                            </div>
                            <small id="match-text"></small>
                        </div>

                        <div class="mb-4 text-center">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                Actualizar contraseña
                            </button>
                        </div>

                    </form>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {

                            const params = new URLSearchParams(window.location.search);

                            if (params.has('error_msg') || params.has('success_msg')) {

                                setTimeout(() => {
                                    const cleanUrl = window.location.origin + window.location.pathname;
                                    window.history.replaceState({}, document.title, cleanUrl);
                                }, 1500);

                            }

                        });
                    </script>


                </div>
            </div>
        </div>

    </div>
</section>

@endsection
