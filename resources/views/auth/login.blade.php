@extends('layouts.app')

@section('content')
    <style>
      

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease;
        }

        .form-control {
            border-color: #dee2e6;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }

        .open-link-box {
            background-color: #e0f2fe;
            border: 1px dashed #0284c7;
            border-radius: 0.5rem;
        }
    </style>

    <div class="container py-3">
        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-md-8 col-lg-5">

                <div class="card login-card border-0 rounded-4">

                    <div class="card-header bg-transparent border-0 text-center pt-4 pb-0">
                        <div class="mb-3">
                            <img src="{{ asset('img/logo1.png') }}" alt="Logo PROSMAN" class="img-fluid"
                                style="max-height: 130px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));">
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Iniciar Sesión</h5>
                        <p class="text-muted mb-0" style="font-size: 0.85rem;">Bienvenido, por favor ingresa tus credenciales</p>
                    </div>

                    <div class="card-body px-4 pb-4 pt-3">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Correo -->
                            <div class="mb-3">
                                <label for="correo" class="form-label text-dark fw-bold text-uppercase mb-1"
                                    style="font-size: 0.75rem;">
                                    <i class="fas fa-envelope text-primary me-1"></i> Correo Electrónico
                                </label>
                                <input id="correo" type="email" name="correo" value="{{ old('correo') }}"
                                    class="form-control rounded-3 @error('correo') is-invalid @enderror"
                                    placeholder="tucorreo@ejemplo.com" required autofocus>
                                @error('correo')
                                    <div class="invalid-feedback fw-bold">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contraseña -->
                            <div class="mb-3">
                                <label for="password" class="form-label text-dark fw-bold text-uppercase mb-1"
                                    style="font-size: 0.75rem;">
                                    <i class="fas fa-lock text-primary me-1"></i> Contraseña
                                </label>

                                <div class="input-group">
                                    <input id="password" type="password" name="password"
                                        class="form-control rounded-start-3 border-end-0 @error('password') is-invalid @enderror"
                                        placeholder="***********" required>

                                    <button class="btn btn-light border border-start-0 text-muted rounded-end-3 px-3"
                                        type="button" id="togglePassword">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                </div>

                                @error('password')
                                    <div class="invalid-feedback d-block fw-bold">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Botón Ingresar -->
                            <div class="d-grid mt-4 mb-3">
                                <button type="submit" class="btn btn-primary text-white rounded-pill shadow-sm fw-bold">
                                    Ingresar <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>

                       
                            <div class="open-link-box p-3 text-center mt-3">
                                <p class="text-dark mb-1 fw-bold" style="font-size: 0.8rem;">
                                    <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> ¿Lo abriste desde tu correo?
                                </p>
                                <p class="text-muted mb-2 mx-auto"
                                    style="font-size: 0.75rem; line-height: 1.2; max-width: 90%;">
                                    Los correos no te dejan salir fácilmente. Mejor <strong>copia el enlace</strong> y
                                    pégalo en Chrome o Safari.
                                </p>

                                <div class="input-group input-group-sm mx-auto mt-2 shadow-sm" style="max-width: 280px;">
                                    <input type="text" id="linkOriginal" class="form-control bg-white text-muted"
                                        value="http://intranetipm.ddns.net:5000/contract/PROSMAN/public/login" readonly
                                        style="font-size: 0.75rem;">
                                    <button class="btn btn-primary fw-bold px-3" type="button"
                                        onclick="copiarEnlaceLogin()">
                                        <i class="fa-regular fa-copy"></i> Copiar
                                    </button>
                                </div>
                            </div>

                            <div class="open-link-box p-3 text-center mt-3 border-warning bg-warning bg-opacity-10">
                                <p class="text-dark mb-2 fw-bold" style="font-size: 0.85rem;">
                                    <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> ¿Estás atascado en tu correo?
                                </p>
                                <p class="text-muted mb-0 mx-auto"
                                    style="font-size: 0.8rem; line-height: 1.3; max-width: 95%;">
                                    Toca los <strong>tres puntitos (⋮)</strong> en la esquina superior derecha de tu
                                    pantalla y selecciona <br>
                                    <i class="fa-brands fa-chrome me-1"></i> <strong>Abrir en el navegador</strong>
                                </p>
                            </div>

                            <div class="w-100 d-flex justify-content-center mt-3 pt-3 border-top border-secondary border-opacity-25">
                                <a href="https://nxg.com.mx" target="_blank"
                                    class="opacity-75 hover-opacity-100 transition-opacity">
                                    <img src="{{ asset('img/nxg3.png') }}" alt="Powered by NextGen"
                                        style="height: 25px; width: auto;">
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="avsie" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">

                <div class="modal-header bg-primary text-white border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-circle-info me-2"></i> PROSMAN AVISOS
                    </h5>
                </div>

                <div class="modal-body p-4 p-md-5">
                    <p class="fs-5 text-dark">
                        Estimado colaborador(a). A través de esta plataforma se llevará a cabo la celebración del contrato
                        con <b>Servicios e Insumos Prosman, S.A. de C.V.</b>
                    </p>
                    <p class="text-muted">
                        Al utilizar este medio, usted acepta y reconoce la validez del uso de medios digitales...
                        <a href="#" target="_blank" class="text-primary fw-bold text-decoration-none"><i
                                class="fa-solid fa-up-right-from-square ms-1"></i> Conoce la NOM</a>.
                    </p>
                    <p class="text-muted mb-0">
                        Asimismo, usted otorga su consentimiento para el uso de medios digitales…
                    </p>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-danger fw-bold px-4" onclick="rechazo()">
                        <i class="fas fa-times me-1"></i> Rechazar
                    </button>
                    <button type="button" class="btn btn-primary fw-bold px-4 shadow-sm" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i> Acepto y Continuo
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mostrar Modal
            const aviso = new bootstrap.Modal(document.getElementById('avsie'));
            aviso.show();

            // Toggle Password
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (togglePassword && passwordInput && toggleIcon) {
                togglePassword.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    toggleIcon.classList.toggle('fa-eye');
                    toggleIcon.classList.toggle('fa-eye-slash');
                });
            }
        });

        function rechazo() {
            Swal.fire({
                icon: 'warning',
                title: 'Atención requerida',
                text: 'No podrás continuar con tu proceso de contratación si no aceptas los términos legales.',
                confirmButtonText: 'Entendido, volveré a leer',
                confirmButtonColor: '#0d6efd',
                customClass: { popup: 'rounded-4' }
            });
        }

 
        function copiarEnlaceLogin() {
            const inputOriginal = document.getElementById('linkOriginal');
            inputOriginal.select();
            inputOriginal.setSelectionRange(0, 99999); 

            try {
                document.execCommand("copy");
                Swal.fire({
                    icon: 'success',
                    title: '¡Enlace copiado!',
                    text: 'Ya puedes pegarlo en tu navegador favorito.',
                    timer: 2000,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-4' }
                });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Tu navegador no permite copiar automáticamente.',
                });
            }
        }
    </script>
@endsection