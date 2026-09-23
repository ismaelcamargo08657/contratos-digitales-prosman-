@extends('layouts.app')

@section('content')

    <style>
        .timeline-wrapper {
            position: relative;
            padding: 10px 0;
            cursor: default;
            /* Fuerza el cursor normal de flecha */
            user-select: none;
            /* Evita que resalten el texto sin querer */
        }

        /* La línea gris que conecta los pasos (solo visible en pantallas grandes) */
        @media (min-width: 992px) {
            .timeline-wrapper::before {
                content: '';
                position: absolute;
                top: 45px;
                /* A la altura de los círculos */
                left: 15%;
                right: 15%;
                height: 3px;
                background-color: #e2e8f0;
                z-index: 1;
            }
        }

        .step-item {
            position: relative;
            z-index: 2;
            /* Mantiene los círculos por encima de la línea */
        }

        .step-circle {
            width: 70px;
            height: 70px;
            background-color: #f8f9fa;
            /* Fondo gris muy clarito */
            border: 4px solid #ffffff;
            /* Borde blanco para que "corte" la línea */
            box-shadow: 0 0 0 2px #e2e8f0;
            /* Falso borde gris */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px auto;
        }

        .step-circle i {
            font-size: 1.6rem;
            color: #6c757d;
            /* Gris neutro, cero llamativo para dar clic */
        }
    </style>

    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-4 bg-light">
                    <!-- Cabecera PROSMAN -->
                    <div class="card-header text-white rounded-top-4 d-flex align-items-center justify-content-between px-4 py-3" style="background-color: #00a3e0;">
                        <span class="h5 mb-0 text-white fw-bold">
                            <i class="fa-solid fa-file-contract me-2"></i> PROSMAN – CONTRATO DIGITAL
                        </span>
                    </div>

                    <div class="card-body p-4">
                        @if (session('status'))
                            <div class="alert alert-success fs-5" role="alert">
                                <i class="fa-solid fa-circle-check me-2"></i> {{ session('status') }}
                            </div>
                        @endif

                        <div class="bg-white rounded p-3 shadow-sm mb-4">
                            <div class="d-flex align-items-center mb-3 border-bottom pb-3">
                                <img src="{{ asset('img/logo1.png') }}" height="60" class="me-4" alt="Logo PROSMAN" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));">
                                <h2 class="fs-5 mb-0 fw-bold text-dark">Plataforma Digital de Documentación Laboral</h2>
                            </div>

                            <div class="text-justify">
                                <p class="mb-3 fs-5">
                                    <i class="fa-solid fa-user-circle me-2 text-primary"></i>
                                    Bienvenido(a):
                                    <span class="fw-bold text-uppercase">
                                        {{ isset($nombreCompleto) ? strtoupper($nombreCompleto) : 'COLABORADOR' }}
                                    </span>
                                </p>

                                <p class="text-muted" style="font-size: 1.1rem;">
                                    A través de esta plataforma, se llevará a cabo la celebración de tu contrato digital,
                                    así como la captura completa de tu información. Es fundamental que todos los datos
                                    ingresados sean verídicos. En caso de detectarse información falsa o incorrecta,
                                    podrá ser motivo de rescisión del contrato digital.
                                </p>
                            </div>

                            <!-- Mensaje de pasos -->
                            <div class="alert alert-info mt-4 mb-3 border-0 border-start border-4 border-info">
                                <p class="fw-bold mb-0 fs-5">
                                    <i class="fa-solid fa-clipboard-list me-2"></i> Para continuar, sigue estos 3 sencillos
                                    pasos:
                                </p>
                            </div>

                            <!-- Aviso aclaratorio -->
                            <div class="alert alert-info mt-4 mb-4 border-0 border-start border-4 border-info">
                                <p class="fw-bold mb-0 fs-5">
                                    <i class="fa-solid fa-map text-info me-2"></i> Guía visual del proceso:
                                    <span class="fw-normal text-muted" style="font-size: 1rem;">(Estos son los pasos que
                                        realizarás más adelante al leer y aceptar términos y condiciones)</span>
                                </p>
                            </div>

                            <!-- Línea de tiempo (Timeline de 3 Pasos PROSMAN) -->
                            <div class="container timeline-wrapper mb-4">
    
    <!-- Línea de fondo -->
    <div class="timeline-line"></div>
    
    <!-- Línea de progreso: Modifica el width según el paso (Ej: 25% = Paso 2, 50% = Paso 3, 75% = Paso 4, 100% = Paso 5) -->
    <div class="timeline-progress" style="width: 50%;"></div>

    <div class="row text-center row-cols-2 row-cols-md-5 g-4">

        <!-- Paso 1 (Completado) -->
        <div class="col step-item step-completed">
            <div class="step-circle">
                <i class="fa-solid fa-check"></i>
            </div>
            <div class="step-title">Paso 1</div>
            <div class="step-desc">Datos Personales</div>
        </div>

        <!-- Paso 2 (Completado) -->
        <div class="col step-item step-completed">
            <div class="step-circle">
                <i class="fa-solid fa-id-card"></i>
            </div>
            <div class="step-title">Paso 2</div>
            <div class="step-desc">Identidad y Firma</div>
        </div>

        <!-- Paso 3 (Activo - Pulsando) -->
        <div class="col step-item step-active">
            <div class="step-circle">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div class="step-title">Paso 3</div>
            <div class="step-desc">Contrato y Anexos</div>
        </div>

        <!-- Paso 4 (Pendiente) -->
        <div class="col step-item">
            <div class="step-circle">
                <i class="fa-solid fa-notes-medical"></i>
            </div>
            <div class="step-title">Paso 4</div>
            <div class="step-desc">Políticas y Médico</div>
        </div>

        <!-- Paso 5 (Pendiente) -->
        <div class="col step-item">
            <div class="step-circle">
                <i class="fa-solid fa-envelope-circle-check"></i>
            </div>
            <div class="step-title">Paso 5</div>
            <div class="step-desc">Revisión y Envío</div>
        </div>

    </div>
</div>

                            <!-- Sección de aceptación con un cuadro distintivo para llamar la atención -->
                            <div class="p-4 bg-white rounded shadow-sm border border-2 border-light">
                                <h5 class="fw-bold mb-3 text-danger">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i> Acción requerida:
                                </h5>

                                <div class="form-check mb-3 d-flex align-items-center">
                                    <input class="form-check-input bg-success border-success" type="checkbox"
                                        id="aceptTermn" style="width: 25px; height: 25px; cursor: pointer; flex-shrink: 0;">

                                    <label class="form-check-label fw-bold ms-3" for="aceptTermn"
                                        style="cursor: pointer; font-size: 1.1rem;">
                                        Acepto, bajo protesta de decir verdad, que todos los datos ingresados en esta
                                        plataforma son verídicos y asumo las consecuencias en caso de falsedad o tergiversación.
                                    </label>
                                </div>

                                <!-- Botón explícito para leer los términos -->
                                <div class="ms-4 ps-2">
                                    <button type="button" class="btn btn-link text-decoration-none p-0 fw-bold" style="color: #00a3e0;"
                                        data-bs-toggle="modal" data-bs-target="#termsModal">
                                        <i class="fa-solid fa-book-open me-1"></i> Leer Términos y Condiciones
                                    </button>
                                </div>

                                <!-- El Modal de Términos PROSMAN -->
                                <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content shadow-lg border-0 rounded-4">
                                            <div class="modal-header bg-white text-dark border-bottom">
                                                <h5 class="modal-title fw-bold" id="termsModalLabel">
                                                    <i class="fa-solid fa-file-contract me-2" style="color: #00a3e0;"></i> Términos y Condiciones
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4 text-muted" style="max-height: 60vh; overflow-y: auto; font-size: 0.95rem;">
                                                <h6 class="fw-bold text-dark mb-3">TÉRMINOS Y CONDICIONES DE USO</h6>
                                                <p><strong><i class="fa-solid fa-calendar-check me-2 text-secondary"></i>Política válida a partir de marzo 2025.</strong></p>
                                                
                                                <p>Servicios e Insumos Prosman, S. A de C. V., es una persona jurídica de
                                                derecho privado, y describe a través de este documento las normas de uso del sitio 
                                                y de cualquier otro sitio web, tienda o aplicación operada por el titular.</p>
                                                
                                                <p>Al navegar por este sitio web, consideramos que está de acuerdo con las condiciones
                                                de uso que figuran a continuación. Si no está de acuerdo con los términos mencionados,
                                                le sugerimos no realizar uso de este sitio web, y, por ende, registrarse o enviar sus datos personales.</p>
                                                
                                                <p>En caso de cambiar nuestras condiciones de uso, publicaremos el nuevo ordenamiento
                                                en este sitio web, con una fecha de revisión actualizada. Mencionando que se puede
                                                modificar este documento en cualquier momento. Si el cambio es significativo, se le
                                                informará de inmediato utilizando los canales de contacto proporcionados, mismos que
                                                se tendrán en nuestra base de datos.</p>
                                                
                                                <hr>
                                                
                                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-user-check me-2"></i> 1. Usuario</h5>
                                                <p>El uso de este sitio web le otorga automáticamente la condición de
                                                Usuario e implica su plena aceptación de todas las directrices y
                                                condiciones incluidas en estas Condiciones. <b>Sin alguna responsabilidad para la razón social o contratante.</b></p>
                                                
                                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-shield-halved me-2"></i> 2. Adhesión y Política de Privacidad</h5>
                                                <p>El uso de este sitio web implica la adhesión a estas Condiciones de
                                                Uso y a la versión más actualizada de la Política de Privacidad de PROSMAN.</p>
                                                
                                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-key me-2"></i> 3. Condiciones de acceso</h5>
                                                <p>En general el acceso al sitio web de PROSMAN es gratuito, y es
                                                responsabilidad del usuario proporcionar la información verídica,
                                                correcta, auténtica, válida, completa y actualizada, de suma
                                                importancia es no revelar su nombre de usuario y contraseña a terceros.</p>
                                                
                                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-laptop-code me-2"></i> 4. Uso de la Plataforma</h5>
                                                <ul class="list-unstyled">
                                                    <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Los usuarios deben ingresar su información de manera precisa para la generación de contratos y anexos.</li>
                                                    <li class="mb-2"><i class="fa-solid fa-id-card text-primary me-2"></i>Se requiere la carga de documentos personales, incluyendo INE por ambas partes.</li>
                                                    <li class="mb-2"><i class="fa-solid fa-pen-nib text-secondary me-2"></i>La firma digital es vinculante, teniendo validez legal conforme a la normativa vigente.</li>
                                                    <li class="mb-2"><i class="fa-solid fa-file-pdf text-danger me-2"></i>Los documentos se convertirán a formato PDF y serán enviados al correo electrónico proporcionado por el usuario.</li>
                                                </ul>

                                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-scale-balanced me-2"></i> 5. Ley Aplicable</h5>
                                                <p> Estos Términos se rigen por las leyes de México y cualquier disputa
                                                será resuelta ante los tribunales competentes de dicha jurisdicción.</p>

                                                <h5 class="text-dark fw-bold mt-4"><i class="fa-solid fa-envelope-circle-check me-2"></i> 6. Contacto</h5>
                                                <p>
                                                    En caso de existir dudas o aclaraciones, con gusto puede
                                                    contactarnos a través del correo electrónico <a href="mailto:atn.clientes@prosman.com" class="fw-bold text-decoration-none">atn.clientes@prosman.com</a>,
                                                    donde responderemos a la brevedad.
                                                </p>
                                            </div>

                                            <div class="modal-footer bg-light rounded-bottom-4">
                                                <!-- Este botón cierra el modal y marca automáticamente el checkbox -->
                                                <button type="button" class="btn text-white btn-lg fw-bold" style="background-color: #2b2e35;" data-bs-dismiss="modal"
                                                    onclick="document.getElementById('aceptTermn').checked = true; document.getElementById('aceptTermn').dispatchEvent(new Event('change'));">
                                                    <i class="fa-solid fa-check me-2"></i> Aceptar Términos y Continuar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Botón de comenzar con retroalimentación -->
                            <div class="d-flex flex-column align-items-center mb-3 mt-5">
                                <button class="btn btn-secondary btn-lg w-50 text-white fw-bold py-3 shadow-sm"
                                    id="comenzar" data-url="{{ route('informacionColaborador') }}" disabled
                                    style="transition: all 0.3s ease;">
                                    <i class="fa-solid fa-arrow-right me-2"></i> Comenzar Proceso
                                </button>
                                <!-- Mensaje de ayuda visual -->
                                <small id="ayudaComenzar" class="text-danger mt-2 fw-bold" style="font-size: 1rem;">
                                    <i class="fa-solid fa-arrow-up me-1"></i> Por favor, marca la casilla de arriba para
                                    poder
                                    comenzar
                                </small>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

      
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const checkbox = document.getElementById('aceptTermn');
                const btnComenzar = document.getElementById('comenzar');
                const ayudaTexto = document.getElementById('ayudaComenzar');

           
                function actualizarBoton() {
                    if (checkbox.checked) {
                        btnComenzar.disabled = false;
                        btnComenzar.classList.remove('btn-secondary');
                        btnComenzar.classList.add('btn-dark'); 
                        btnComenzar.style.backgroundColor = '#2b2e35';
                        ayudaTexto.style.visibility = 'hidden'; 
                    } else {
                        btnComenzar.disabled = true;
                        btnComenzar.style.backgroundColor = ''; 
                        btnComenzar.classList.remove('btn-dark');
                        btnComenzar.classList.add('btn-secondary');
                        ayudaTexto.style.visibility = 'visible'; 
                    }
                }

                // Escuchar cambios en el checkbox
                checkbox.addEventListener('change', actualizarBoton);

                // Redirección al hacer clic
                btnComenzar.addEventListener('click', function () {
                    if (checkbox.checked) {
                        // Feedback visual de carga
                        this.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Cargando...';
                        window.location.href = this.getAttribute('data-url');
                    }
                });
            });
        </script>
@endsection