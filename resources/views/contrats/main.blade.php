@extends('layouts.app')

@section('content')
    <style>
        /* ==========================================
           ESTILOS DEL TRACKER DE PASOS (TIMELINE)
        ========================================== */
        .timeline-wrapper {
            position: relative;
            padding: 1.5rem 0;
        }
        
        .timeline-line {
            position: absolute;
            top: 45px;
            left: 16%;
            right: 16%;
            height: 4px;
            background-color: #e9ecef;
            z-index: 1;
            border-radius: 2px;
        }
        
        .timeline-progress {
            position: absolute;
            top: 45px;
            left: 16%;
            height: 4px;
            background-color: #0d6efd;
            z-index: 2;
            border-radius: 2px;
            transition: width 0.4s ease;
        }
        
        .step-item {
            position: relative;
            z-index: 3;
        }
        
        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 1.2rem;
            background-color: #f8f9fa;
            border: 3px solid #e9ecef;
            color: #adb5bd;
            transition: all 0.3s ease;
            background-clip: padding-box;
        }
        
        .step-item.step-completed .step-circle {
            background-color: #198754;
            border-color: #198754;
            color: white;
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.2);
        }
        
        .step-item.step-active .step-circle {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
            box-shadow: 0 0 0 5px rgba(13, 110, 253, 0.25);
            animation: pulseBlueTracker 2s infinite;
        }
        
        @keyframes pulseBlueTracker {
            0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
            100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }

 
        .card-step-completed {
            background-color: #f8f9fa;
            border: 2px solid #dee2e6;
            opacity: 0.9;
            transition: all 0.3s;
        }
        .card-step-completed:hover {
            opacity: 1;
            border-color: #adb5bd;
        }
        
        .card-step-pending {
            background-color: #ffffff;
            border: 2px solid #0d6efd; 
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.1) !important;
            transform: translateY(-5px);
        }

        /* Estilos de la Encuesta */
        .rating-item {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .rating-item label {
            cursor: pointer;
        }
        .rating-item i {
            transition: all 0.3s ease;
            color: #adb5bd; 
        }
        .rating-item input:checked + label i {
            color: #0d6efd !important;
            transform: scale(1.4);
            filter: drop-shadow(0px 4px 6px rgba(13, 110, 253, 0.3));
        }
        .rating-item input:checked + label span {
            color: #0d6efd;
            font-weight: 800 !important;
        }

        /* Botón Flotante Ayuda */
        .floating-help-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1050;
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 22px;
            font-weight: bold;
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.4);
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: bounceAndPulse 2s infinite ease-in-out;
        }
        .floating-help-btn:hover {
            transform: scale(1.08);
            color: white;
            box-shadow: 0 15px 30px rgba(13, 110, 253, 0.6);
        }
        @keyframes bounceAndPulse {
            0% { transform: translateY(0); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
            50% { transform: translateY(-5px); box-shadow: 0 0 0 12px rgba(13, 110, 253, 0); }
            100% { transform: translateY(0); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }
    </style>

    @php
        // Validación para saber si TODOS los documentos requeridos ya están completados.
        $allCompleted = ($contrato->status_ine == 0 && $contrato->status_firma == 0 && $contrato->status_anexos == 0 && $contrato->status_contratos == 0);
    @endphp

    <div class="container py-3">

        <!-- ==========================================
             TIMELINE / STEPPER HORIZONTAL
        ========================================== -->
        

        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">

                <!-- MAIN CARD -->
                <div class="card shadow-lg border-0 rounded-4 bg-white mb-4">
                    
                    <div class="card-header rounded-top-4 px-4 py-3 d-flex align-items-center justify-content-between colorprincipal text-dark">
                        <span class="h5 mb-0 fw-bold">
                            <i class="fa-solid fa-user-check me-2"></i> Proceso de Contratación - Paso {{ $allCompleted ? '3/3' : '2/3' }}
                        </span>
                        
                        <button type="button" class="btn btn-light btn-sm rounded-pill shadow-sm text-dark fw-bold border" onclick="location.reload();">
                            <i class="fa-solid fa-rotate me-1"></i> Actualizar pantalla
                        </button>
                    </div>

                    <div class="card-body p-4 p-md-5">

                        <div class="alert alert-info border-start border-4 border-info rounded-3 mb-4 shadow-sm">
                            <h5 class="text-secondary mb-1" style="font-size: 1.1rem;">Bienvenido(a):</h5>
                            <span class="fw-bold fs-4 text-dark text-uppercase">
                                <i class="fa-solid fa-user-circle me-2 text-primary"></i> 
                                {{ isset($nombreCompleto) ? strtoupper($nombreCompleto) : 'COLABORADOR' }}
                            </span>
                            <hr class="border-secondary opacity-25">
                            <p class="mb-0 text-dark">
                                Aquí podrás ver tu progreso. Las tareas que te faltan están resaltadas con un <strong>borde azul</strong>.
                            </p>
                        </div>
                    
                        <div class="row g-4 mt-2 justify-content-center">

                            <!-- INE Y FIRMA -->
                            <div class="col-md-3 col-sm-6">
                                @php $firmaCompletada = ($contrato && $contrato->status_ine == 0 && $contrato->status_firma == 0); @endphp
                                
                                <div class="card text-center p-3 h-100 rounded-4 {{ $firmaCompletada ? 'card-step-completed' : 'card-step-pending' }}">
                                    <div class="mb-3 mt-2">
                                        <i class="fa-solid fa-file-signature fa-2x {{ $firmaCompletada ? 'text-dark' : 'text-primary' }}"></i>
                                    </div>
                                    <h6 class="fw-bold mb-3 text-dark">Firma Digital</h6>

                                    @if ($firmaCompletada)
                                        <div class="mt-auto">
                                            <span class="badge bg-light text-dark border border-secondary p-2 rounded-pill w-100 mb-2">
                                                <i class="fa-solid fa-check-circle me-1"></i> Completado
                                            </span>
                                            <p class="text-muted small mb-0">Firma guardada</p>
                                        </div>
                                    @else
                                        <div class="mt-auto">
                                            <p class="text-dark small mb-2 fw-semibold">Acción requerida:</p>
                                            <a href="{{ route('firma_digital') }}" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                Realizar firma <i class="fa-solid fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- CONTRATO -->
                            @if ($tipoContrato && $contrato && $contrato->status_ine == 0 && $contrato->status_firma == 0)
                                <div class="col-md-3 col-sm-6">
                                    @php
                                        $contratoCompletado = ($contrato->status_contratos == 0);
                                        $tituloContrato = 'Contrato Digital';
                                        $rutaContrato = '#';
                                        switch ($tipoContrato) {
                                            case 1: $tituloContrato = 'Contrato Digital (Inicial)'; $rutaContrato = route('contrato'); break;
                                            case 2: $tituloContrato = 'Contrato (Preterminado)'; $rutaContrato = route('contrato_preterminado'); break;
                                            case 3: $tituloContrato = 'Contrato (Cubredescansos)'; $rutaContrato = route('contrato.cubredescansos'); break;
                                        }
                                    @endphp

                                    <div class="card text-center p-3 h-100 rounded-4 {{ $contratoCompletado ? 'card-step-completed' : 'card-step-pending' }}">
                                        <div class="mb-3 mt-2">
                                            <i class="fa-solid fa-file-contract fa-2x {{ $contratoCompletado ? 'text-dark' : 'text-primary' }}"></i>
                                        </div>
                                        <h6 class="fw-bold mb-3 text-dark">{{ $tituloContrato }}</h6>

                                        @if ($contratoCompletado)
                                            <div class="mt-auto">
                                                <span class="badge bg-light text-dark border border-secondary p-2 rounded-pill w-100 mb-2">
                                                    <i class="fa-solid fa-check-circle me-1"></i> Completado
                                                </span>
                                                <p class="text-muted small mb-0">Firmado correctamente</p>
                                            </div>
                                        @else
                                            <div class="mt-auto">
                                                <p class="text-dark small mb-2 fw-semibold">Acción requerida:</p>
                                                <a href="{{ $rutaContrato }}" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                    Leer y Firmar <i class="fa-solid fa-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- ANEXOS -->
                         <!-- ANEXOS -->
                            @if ($contrato->status_ine == 0 && $contrato->status_firma == 0 && $contrato->status_contratos == 0)
                                <div class="col-md-3">
                                    @php $anexosCompletados = (isset($contrato) && $contrato->status_anexos == 0); @endphp
                                    
                                    <div class="card text-center p-3 h-100 rounded-4 {{ $anexosCompletados ? 'card-step-completed' : 'card-step-pending' }}">
                                        <div class="mb-3 mt-2">
                                            <i class="fa-solid fa-paperclip fa-2x {{ $anexosCompletados ? 'text-dark' : 'text-primary' }}"></i>
                                        </div>
                                        <h6 class="fw-bold mb-3 text-dark">Anexos del Proyecto</h6>

                                        @if ($anexosCompletados)
                                            <div class="mt-auto">
                                                <span class="badge bg-light text-dark border border-secondary p-2 rounded-pill w-100 mb-2">
                                                    <i class="fa-solid fa-check-circle me-1"></i> Completado
                                                </span>
                                                <p class="text-muted small mb-0">Anexos firmados correctamente</p>
                                            </div>
                                        @else
                                            <div class="mt-auto">
                                                <p class="text-dark small mb-2 fw-semibold">Acción requerida:</p>
                                                
                                                @if (isset($tipoContrato) && $tipoContrato == 3)
                                                    <p class="text-muted small mb-2">Proyecto: Cubredescansos</p>
                                                    <a href="{{ route('anexos.cubres') }}" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                        Ver Anexo <i class="fa-solid fa-arrow-right ms-1"></i>
                                                    </a>
                                                @elseif (isset($proyectoAsignado))
                                                    @switch($proyectoAsignado)
                                                        @case(1)
                                                            <p class="text-muted small mb-2">Proyecto: CYA</p>
                                                            <a href="{{ route('anexoscya') }}" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                                Ver Anexo <i class="fa-solid fa-arrow-right ms-1"></i>
                                                            </a>
                                                        @break

                                                        @case(2)
                                                            <p class="text-muted small mb-2">Proyecto: TALISIS</p>
                                                            <a href="{{ route('anexos.talisis') }}" class="btn btn-dark btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                                Ver Anexo <i class="fa-solid fa-arrow-right ms-1"></i>
                                                            </a>
                                                        @break

                                                        @case(3)
                                                            <p class="text-muted small mb-2">Proyecto: AFORE</p>
                                                            <a href="{{ route('anexos.afore') }}" class="btn btn-dark btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                                Ver Anexo <i class="fa-solid fa-arrow-right ms-1"></i>
                                                            </a>
                                                        @break

                                                        @case(4)
                                                            <p class="text-muted small mb-2">Proyecto: FARMACOS</p>
                                                            <a href="{{ route('anexos.farmacos') }}" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                                Ver Anexo <i class="fa-solid fa-arrow-right ms-1"></i>
                                                            </a>
                                                        @break

                                                        @case(5)
                                                            <p class="text-muted small mb-2">Proyecto: UNID</p>
                                                            <a href="{{ route('anexosunid') }}" class="btn btn-dark btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                                Ver Anexo <i class="fa-solid fa-arrow-right ms-1"></i>
                                                            </a>
                                                        @break

                                                        @case(6)
                                                            <p class="text-muted small mb-2">Proyecto: DIREGO</p>
                                                            <a href="{{ route('anexosdirego') }}" class="btn btn-dark btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                                Ver Anexo <i class="fa-solid fa-arrow-right ms-1"></i>
                                                            </a>
                                                        @break

                                                        @default
                                                            <p class="text-danger small">Proyecto no reconocido</p>
                                                    @endswitch
                                                @else
                                                    <p class="text-warning small">Sin proyecto asignado</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- CUESTIONARIO MÉDICO -->
                            <div class="col-md-3 col-sm-6">
                                @php
                                    $cuestionarioMedico = \App\Models\Medico::where('idColaborador', $contrato->idColaborador)->first();
                                    $medicoCompletado = ($cuestionarioMedico && $cuestionarioMedico->cuestionario == 1);
                                @endphp

                                <div class="card text-center p-3 h-100 rounded-4 {{ $medicoCompletado ? 'card-step-completed' : 'card-step-pending' }}">
                                    <div class="mb-3 mt-2">
                                        <i class="fa-solid fa-notes-medical fa-2x {{ $medicoCompletado ? 'text-dark' : 'text-primary' }}"></i>
                                    </div>
                                    <h6 class="fw-bold mb-3 text-dark">Cuestionario Médico</h6>

                                    @if ($medicoCompletado)
                                        <div class="mt-auto">
                                            <span class="badge bg-light text-dark border border-secondary p-2 rounded-pill w-100 mb-2">
                                                <i class="fa-solid fa-check-circle me-1"></i> Completado
                                            </span>
                                            <a href="{{ asset('storage/Datos_Colaborador/' . $contrato->idColaborador . '/historial/cuestionario medico/Cuestionario_Medico_' . $contrato->idColaborador . '.pdf') }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill w-100">
                                                <i class="fa-solid fa-file-pdf me-1"></i> Ver PDF
                                            </a>
                                        </div>
                                    @else
                                        <div class="mt-auto">
                                            <p class="text-dark small mb-2 fw-semibold">Acción requerida:</p>
                                            <a href="{{ route('cuestionario.create', $contrato->idColaborador) }}" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold shadow-sm">
                                                Responder test <i class="fa-solid fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                          
                            <div class="col-md-3 col-sm-6">
                                <div class="card text-center p-3 h-100 rounded-4 card-step-completed">
                                    <div class="mb-3 mt-2">
                                        <i class="fa-solid fa-mobile-screen-button fa-2x text-dark"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2 text-dark">PROSMAN TASK</h6>
                                    <p class="text-muted small" style="line-height: 1.2;">Obligatorio para el registro de tu asistencia.</p>
                                    
                                    <div class="mt-auto">
                                        <a href="https://play.google.com/store/apps/details?id=com.josuesito.RegistroApp&hl=es_MX" target="_blank" class="btn btn-outline-dark btn-sm w-100 rounded-pill">
                                            <i class="fa-brands fa-google-play me-1"></i> Descargar
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div> 

                        <!-- GENERAR PDF Y CORREO FINAL -->
                        @if ($allCompleted)
                            <hr class="my-5 border-secondary border-opacity-25">
                            
                            <div class="p-4 bg-light border border-dark border-2 rounded-4 text-center mx-auto shadow-sm" style="max-width: 600px;">
                                <h4 class="fw-bold text-dark mb-3"><i class="fa-solid fa-check-double me-2 text-primary"></i>¡Todos los pasos completados!</h4>
                                <p class="text-dark mb-4">Proceso de Contratación finalizado. Ahora puedes descargar tu contrato digital oficial.</p>
                                
                                @if ($contrato->pdf_status == 1)
                                    <form action="{{ route('generar.pdf') }}" method="GET">
                                        <button type="submit" class="btn btn-primary text-light btn-lg w-100 rounded-pill fw-bold shadow mb-3">
                                            <i class="fa-solid fa-file-pdf me-2"></i> Generar Contrato Digital PDF
                                        </button>
                                    </form>
                                @elseif ($contrato->pdf_status == 0)
                                    <a href="{{ route('view.contrato') }}" target="_blank" class="btn btn-primary text-light btn-lg w-100 rounded-pill fw-bold shadow mb-3">
                                        <i class="fa-solid fa-eye me-2"></i> Visualizar Contrato
                                    </a>
                                @endif

                                <button type="button" class="btn btn-outline-dark w-100 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalCorreo">
                                    <i class="fa-solid fa-envelope me-2"></i> Enviar copia a mi correo
                                </button>
                            </div>
                        @else
                            <div class="alert alert-light border border-2 text-center rounded-4 mt-5 py-4 text-dark shadow-sm">
                                <i class="fa-solid fa-spinner fa-spin fa-2x mb-3 text-primary"></i><br>
                                <span class="fs-5 fw-semibold">Aún faltan pasos por completar para generar tu contrato final.</span>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- MODAL CORREO -->
    <div class="modal fade" id="modalCorreo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-envelope-open-text text-primary me-2"></i> Enviar contrato por correo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="fs-5 text-dark">¿Deseas que te enviemos una copia oficial de tu contrato a tu correo personal?</p>

                    @if (session('success')) <div class="alert alert-primary">{{ session('success') }}</div> @endif
                    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

                    <form action="{{ route('enviar.contrato') }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill shadow-sm">
                            <i class="fa-solid fa-paper-plane me-2"></i> Sí, enviar ahora
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ENCUESTA -->
    <form action="{{ route('satisfaccion.store') }}" method="POST" id="formEncuestaSatisfaccion">
        @csrf
        <input type="hidden" name="id_contrato" value="{{ $contrato->id }}">
        <input type="hidden" name="idColaborador" value="{{ $contrato->idColaborador }}">
        <input type="hidden" name="idCallCenter" value="{{ $contrato->idCallCenter }}">

        <div class="modal fade" id="modalEncuesta" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header bg-light border-bottom rounded-top-4">
                        <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-clipboard-check text-primary me-2"></i> ¡Firma finalizada!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-3 mb-2 text-primary">
                                <i class="fa-solid fa-star fa-2x"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Ayúdanos a mejorar</h5>
                            <p class="text-dark small">Por favor, evalúa nuestra atención al cliente.</p>
                        </div>

                        <!-- Pregunta 1 -->
                        <div class="mb-4">
                            <label class="fw-bold mb-3 text-dark">1. Amabilidad del personal</label>
                            <div class="d-flex justify-content-between bg-light p-3 rounded-4 border">
                                <div class="rating-item text-center">
                                    <input type="radio" name="p1" class="d-none" id="mala" value="Mala" required>
                                    <label for="mala">
                                        <i class="fa-solid fa-face-angry fa-3x mb-1"></i><br>
                                        <span class="small text-dark d-block mt-1 fw-semibold">Mala</span>
                                    </label>
                                </div>
                                <div class="rating-item text-center">
                                    <input type="radio" name="p1" class="d-none" id="regular" value="Regular">
                                    <label for="regular">
                                        <i class="fa-solid fa-face-meh fa-3x mb-1"></i><br>
                                        <span class="small text-dark d-block mt-1 fw-semibold">Regular</span>
                                    </label>
                                </div>
                                <div class="rating-item text-center">
                                    <input type="radio" name="p1" class="d-none" id="buena" value="Buena">
                                    <label for="buena">
                                        <i class="fa-solid fa-face-smile fa-3x mb-1"></i><br>
                                        <span class="small text-dark d-block mt-1 fw-semibold">Buena</span>
                                    </label>
                                </div>
                                <div class="rating-item text-center">
                                    <input type="radio" name="p1" class="d-none" id="excelente" value="Excelente">
                                    <label for="excelente">
                                        <i class="fa-solid fa-face-laugh-beam fa-3x mb-1"></i><br>
                                        <span class="small text-dark d-block mt-1 fw-semibold">Excelente</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 2 -->
                        <div class="mb-4">
                            <label class="fw-bold mb-2 text-dark">2. ¿Te guiaron bien durante la firma digital?</label>
                            <select class="form-select form-select-lg border-secondary rounded-3 bg-light text-dark" name="p2" required style="font-size: 1rem;">
                                <option selected disabled value="">Selecciona una respuesta...</option>
                                <option value="Sí, me explicaron paso a paso.">Sí, me explicaron paso a paso.</option>
                                <option value="Fue un poco confuso, pero pude.">Fue un poco confuso, pero pude.</option>
                                <option value="No, tuve que adivinar cómo firmar.">No, tuve que adivinar cómo firmar.</option>
                            </select>
                        </div>

                        <!-- Pregunta 3 -->
                        <div class="mb-4">
                            <label class="fw-bold mb-2 text-dark">3. ¿Qué tan fácil fue usar la plataforma?</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-secondary text-dark"><i class="fa-solid fa-mobile-screen"></i></span>
                                <select class="form-select border-secondary rounded-end-3 bg-light text-dark" name="p3" required style="font-size: 1rem;">
                                    <option selected disabled value="">Selecciona una opción...</option>
                                    <option value="Muy fácil, se entiende todo.">Muy fácil, se entiende todo.</option>
                                    <option value="Fácil, pero tuve pequeñas dudas.">Fácil, pero tuve pequeñas dudas.</option>
                                    <option value="Algo complicado / confuso.">Algo complicado / confuso.</option>
                                    <option value="Muy difícil, necesité mucha ayuda.">Muy difícil, necesité mucha ayuda.</option>
                                </select>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer border-0 bg-light rounded-bottom-4 p-3">
                        <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill fw-bold shadow-sm">
                            <i class="fa-solid fa-paper-plane me-2"></i> Enviar mis respuestas
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- MODAL DE AYUDA GENERAL -->
    <div class="modal fade" id="modalAyudaGeneral" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-circle-question me-2"></i> Guía rápida: Tu panel de progreso
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 p-md-5">
                    <div class="row g-4">
                        
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4 h-100 border border-primary">
                                <h6 class="fw-bold text-primary mb-2">
                                    <i class="fa-solid fa-circle-exclamation me-2"></i> Tarjetas con Borde Azul
                                </h6>
                                <p class="text-muted small mb-0">
                                    Indican las <strong>acciones requeridas</strong> que te hacen falta completar (como firmar tu contrato, anexos o contestar tu cuestionario médico). Toca el botón azul de cada tarjeta para realizarlas.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4 h-100 border">
                                <h6 class="fw-bold text-dark mb-2">
                                    <i class="fa-solid fa-check-circle text-success me-2"></i> Tarjetas con Fondo Gris
                                </h6>
                                <p class="text-muted small mb-0">
                                    Significa que ese paso ya fue completado y validado con éxito. ¡Ya no tienes que hacer nada en esa sección!
                                </p>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="p-3 bg-info bg-opacity-10 rounded-4 border border-info">
                                <h6 class="fw-bold text-dark mb-2">
                                    <i class="fa-solid fa-file-pdf me-2"></i> ¿Cuándo descargo mi contrato?
                                </h6>
                                <p class="text-muted small mb-0">
                                    Una vez que todas tus tarjetas aparezcan como <strong>"Completado"</strong>, se desbloqueará automáticamente la sección inferior para generar, visualizar o enviar a tu correo el PDF oficial de tu contratación.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-primary w-100 rounded-pill fw-bold py-2" data-bs-dismiss="modal">
                        ¡Entendido, continuar con mi proceso!
                    </button>
                </div>

            </div>
        </div>
    </div>


    <!-- BOTÓN FLOTANTE ANIMADO -->
    <button type="button" class="floating-help-btn" data-bs-toggle="modal" data-bs-target="#modalAyudaGeneral">
        <i class="fa-solid fa-circle-question fa-bounce fs-4"></i>
        <span>¿Necesitas ayuda?</span>
    </button>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pdfStatus = {{ $contrato->pdf_status ?? 1 }};
            const statusEncuesta = {{ $contrato->status_encuesta ?? 0 }};

            if (pdfStatus === 0 && statusEncuesta === 0) {
                setTimeout(function() {
                    var modalEncuesta = new bootstrap.Modal(document.getElementById('modalEncuesta'));
                    modalEncuesta.show();
                }, 1500); 
            }

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Excelente!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#212529', 
                    confirmButtonText: 'Aceptar',
                    customClass: {
                        popup: 'rounded-4'
                    }
                });
            @endif
        });
    </script>
@endsection