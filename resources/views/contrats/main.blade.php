@extends('layouts.app')

@section('content')






 <form action="{{ route('satisfaccion.store') }}" method="POST" id="formEncuestaSatisfaccion">
        @csrf
        <input type="hidden" name="id_contrato" value="{{ $contrato->id }}">
        <input type="hidden" name="idColaborador" value="{{ $contrato->idColaborador }}">
        <input type="hidden" name="idCallCenter" value="{{ $contrato->idCallCenter }}">
       

        <div class="modal fade" id="modalEncuesta" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header bg-primary text-white rounded-top-4">
                        <h5 class="modal-title"><i class="fa-solid fa-pen-nib me-2"></i>¡Firma de contrato finalizada!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            <i class="fa-solid fa-user-tie fa-3x text-drak"></i>
                            <p class="mt-2 fw-bold ">Ayúdanos a evaluar nuestra atencion al cliente :</p>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 small text-uppercase ">1. Amabilidad del personal</label>
                            <div class="d-flex justify-content-around bg-light p-3 rounded-3 border rating-group">
                                <div class="rating-item">
                                    <input type="radio" name="p1" class="d-none" id="mala" value="Mala"
                                        required>
                                    <label for="mala" class="text-center"><i
                                            class="fa-solid fa-face-angry fa-2x text-muted"></i><br><span
                                            class="small fw-bold">Mala</span></label>
                                </div>
                                <div class="rating-item">
                                    <input type="radio" name="p1" class="d-none" id="regular" value="Regular">
                                    <label for="regular" class="text-center"><i
                                            class="fa-solid fa-face-meh fa-2x text-muted"></i><br><span
                                            class="small fw-bold">Regular</span></label>
                                </div>
                                <div class="rating-item">
                                    <input type="radio" name="p1" class="d-none" id="buena" value="Buena">
                                    <label for="buena" class="text-center"><i
                                            class="fa-solid fa-face-smile fa-2x text-muted"></i><br><span
                                            class="small fw-bold">Buena</span></label>
                                </div>
                                <div class="rating-item">
                                    <input type="radio" name="p1" class="d-none" id="excelente" value="Excelente">
                                    <label for="excelente" class="text-center"><i
                                            class="fa-solid fa-face-laugh-beam fa-2x text-muted"></i><br><span
                                            class="small fw-bold">Excelente</span></label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 small text-uppercase">2. ¿Te guiaron bien durante la firma
                                digital?</label>
                            <select class="form-select border-primary-subtle" name="p2" required>
                                <option selected disabled value="">Selecciona una respuesta...</option>
                                <option value="Sí, me explicaron paso a paso.">Sí, me explicaron paso a paso.</option>
                                <option value="Fue un poco confuso, pero pude.">Fue un poco confuso, pero pude.</option>
                                <option value="No, tuve que adivinar cómo firmar.">No, tuve que adivinar cómo firmar.
                                </option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 small text-uppercase ">3. ¿Qué tan fácil fue usar la
                                plataforma?</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-dark-subtle "><i
                                        class="fa-solid fa-mobile"></i></span>
                                <select class="form-select border-primary-subtle shadow-sm" name="p3" required>
                                    <option selected disabled value="">Selecciona una opción...</option>
                                    <option value="Muy fácil, se entiende todo.">Muy fácil, se entiende todo.</option>
                                    <option value="Fácil, pero tuve pequeñas dudas.">Fácil, pero tuve pequeñas dudas.
                                    </option>
                                    <option value="Algo complicado / confuso.">Algo complicado / confuso.</option>
                                    <option value="Muy difícil, necesité mucha ayuda.">Muy difícil, necesité mucha ayuda.
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">
                            <i class="fa-solid fa-check-circle me-2"></i>Finalizar Proceso
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>


    <div class="container py-1">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-10">

                <div class="card shadow-lg border-0 rounded-4 bg-white">

                    <div
                        class="card-header rounded-top-4 px-4 py-3 d-flex align-items-center justify-content-between colorprincipal">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10  rounded-circle d-flex align-items-center justify-content-center me-3"
                                style="width: 48px; height: 48px;">
                                <i class="fa-solid fa-user-check fs-5"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-0 fw-bold text-uppercase tracking-wide">Paso 2 de 3</p>
                                <h5 class="mb-0 fw-bold">Proceso de Contratación</h5>
                            </div>
                        </div>

                        <button type="button" class="btn btn-danger btn-sm rounded-pill shadow-sm"
                            onclick="location.reload();">
                            <i class="fa-solid fa-rotate me-1"></i> Recargar
                        </button>
                    </div>
                    <div class="card-body p-4">

                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="vr text-primary opacity-75"
                                    style="width: 4px; height: 40px; border-radius: 2px;"></div>
                                <div>
                                    <h4 class="fw-bold text-dark mb-0 nombreTrabajador" style="letter-spacing: -0.5px;">
                                        {{ isset($nombreCompleto) ? strtoupper($nombreCompleto) : 'COLABORADOR' }}
                                    </h4>
                                    <small class="text-muted text-uppercase fw-semibold tracking-wider"
                                        style="font-size: 0.75rem;">Panel de contrato digital</small>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mt-2">

                            <div class="col-md-3">
                                <div class="card shadow-sm text-center p-3 h-100 card-step">

                                    <i class="fa-solid fa-file-signature fa-2x mb-2"></i>
                                    <h6 class="fw-bold mb-2">INE Y FIRMA DIGITAL</h6>

                                    @if ($contrato && $contrato->status_ine == 0 && $contrato->status_firma == 0)
                                        <span class="badge bg-primary mb-2">
                                            <i class="fa-solid fa-check"></i> Completado
                                        </span>

                                        <p class="text-primary small">
                                            Firma electrónica finalizada
                                        </p>
                                    @else
                                        <p class="text-muted small">
                                            Realiza tu firma electrónica
                                        </p>

                                        <a href="{{ route('firma_digital') }}"
                                            class="btn btn-outline-primary btn-sm mt-auto">
                                            Revisar
                                        </a>
                                    @endif

                                </div>
                            </div>

                            @if ($tipoContrato && $contrato && $contrato->status_ine == 0 && $contrato->status_firma == 0)
                                <div class="col-md-3">
                                    <div class="card shadow-sm text-center p-3 h-100 card-step">
                                        <i class="fa-solid fa-file-contract fa-2x mb-2"></i>

                                        @php
                                            $tituloContrato = 'Contrato Digital';
                                            $rutaContrato = '#';

                                            switch ($tipoContrato) {
                                                case 1:
                                                    $tituloContrato = 'Contrato Digital (Inicial)';
                                                    $rutaContrato = route('contrato');
                                                    break;
                                                case 2:
                                                    $tituloContrato = 'Contrato Digital (Preterminado)';
                                                    $rutaContrato = route('contrato_preterminado');
                                                    break;
                                                case 3:
                                                    $tituloContrato = 'Contrato Digital (CD)';
                                                    $rutaContrato = route('contrato.cubredescansos');
                                                    break;
                                            }
                                        @endphp

                                        <h6 class="fw-bold mb-2">{{ $tituloContrato }}</h6>

                                        @if ($contrato->status_contratos == 0)
                                            <span class="badge bg-primary mb-2">
                                                <i class="fa-solid fa-check"></i> Completado
                                            </span>
                                            <p class="text-primary small">Contrato firmado correctamente</p>
                                        @else
                                            <p class="text-muted small">Revisa y firma tu contrato</p>
                                            <a href="{{ $rutaContrato }}" class="btn btn-outline-primary btn-sm">
                                                Revisar
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if ($contrato->status_ine == 0 && $contrato->status_firma == 0 && $contrato->status_contratos == 0)
                                <div class="col-md-3">
                                    <div class="card shadow-sm text-center p-3 h-100 card-step">
                                        <div class="mb-2"><i class="fa-solid fa-paperclip fa-2x"></i></div>
                                        <h6 class="fw-bold mb-2">Anexos del Proyecto</h6>

                                        @if (isset($contrato) && $contrato->status_anexos == 0)
                                            <span class="badge bg-primary mb-2">
                                                <i class="fa-solid fa-check"></i> Completado
                                            </span>
                                            <p class="text-primary small">Anexos firmados correctamente</p>
                                        @else
                                            @if (isset($tipoContrato) && $tipoContrato == 3)
                                                <p class="text-muted small">Proyecto: Cubredescansos</p>
                                                <a href="{{ route('anexos.cubres') }}"
                                                    class="btn btn-outline-primary btn-sm mt-auto w-100">Ver Anexo</a>
                                            @elseif (isset($proyectoAsignado))
                                                @switch($proyectoAsignado)
                                                    @case(1)
                                                        <p class="text-muted small">Proyecto: CYA</p>
                                                        <a href="{{ route('anexoscya') }}"
                                                            class="btn btn-outline-primary btn-sm mt-auto w-100">Ver Anexo</a>
                                                    @break

                                                    @case(2)
                                                        <p class="text-muted small">Proyecto: TALISIS</p>
                                                        <a href="{{ route('anexos.talisis') }}"
                                                            class="btn btn-outline-dark btn-sm mt-auto w-100">Ver Anexo</a>
                                                    @break

                                                    @case(3)
                                                        <p class="text-muted small">Proyecto: AFORE</p>
                                                        <a href="{{ route('anexos.afore') }}"
                                                            class="btn btn-outline-dark btn-sm mt-auto w-100">Ver Anexo</a>
                                                    @break

                                                    @case(4)
                                                        <p class="text-muted small">Proyecto: FARMACOS</p>
                                                        <a href="{{ route('anexos.farmacos') }}"
                                                            class="btn btn-outline-primary btn-sm mt-auto w-100">Ver Anexo</a>
                                                    @break

                                                    @case(5)
                                                        <p class="text-muted small">Proyecto: UNID</p>
                                                        <a href="{{ route('anexosunid') }}"
                                                            class="btn btn-outline-dark btn-sm mt-auto w-100">Ver Anexo</a>
                                                    @break


                                                     @case(6)
                                                        <p class="text-muted small">Proyecto: DIREGO</p>
                                                        <a href="{{ route('anexosdirego') }}"
                                                            class="btn btn-outline-dark btn-sm mt-auto w-100">Ver Anexo</a>
                                                    @break

                                                    @default
                                                        <p class="text-danger small">Proyecto no reconocido</p>
                                                @endswitch
                                            @else
                                                <p class="text-warning small">Sin proyecto asignado</p>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif


                            <input type="hidden" name="tipo_contrato" value="90">


                            <div class="col-md-3">
                                <div class="card shadow-sm text-center p-3 h-100 card-step">
                                    <div class="mb-2"><i class="fa-solid fa-notes-medical fa-2x"></i></div>
                                    <h6 class="fw-bold mb-2">Cuestionario Médico</h6>

                                    @php

                                        $cuestionarioMedico = \App\Models\Medico::where(
                                            'idColaborador',
                                            $contrato->idColaborador,
                                        )->first();
                                    @endphp

                                    @if ($cuestionarioMedico && $cuestionarioMedico->cuestionario == 1)
                                        <span class="badge bg-primary mb-2">
                                            <i class="fa-solid fa-check"></i> Completado
                                        </span>

                                        <a href="{{ asset('storage/Datos_Colaborador/' . $contrato->idColaborador . '/historial/cuestionario medico/Cuestionario_Medico_' . $contrato->idColaborador . '.pdf') }}"
                                            target="_blank" class="btn btn-sm btn-outline-secondary mt-2">
                                            <i class="fa-solid fa-file-pdf"></i> Ver PDF
                                        </a>
                                    @else
                                        <a href="{{ route('cuestionario.create', $contrato->idColaborador) }}"
                                            class="btn btn-primary btn-sm mt-2">
                                            Llenar Cuestionario
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card shadow-sm text-center p-3 h-100 card-step">
                                    <div class="mb-2">
                                        <i class="fa-solid fa-gavel fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Reglamento Interior</h6>
                                    <p class="text-muted small">Consulta el reglamento.</p>

                                    <div class="mt-auto">
                                        <a href="{{ route('reglamento') }}"
                                            class="btn btn-outline-primary btn-sm w-100 mb-2">
                                            <i class="me-1"></i> Revisar
                                        </a>

                                        <a href="{{ route('reglamento.descargar') }}"
                                            class="btn btn-light btn-sm w-100 text-danger">
                                            <i class="fa-solid fa-file-pdf me-1"></i> Descargar PDF
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card shadow-sm text-center p-3 h-100 card-step">
                                    <i class="fa-solid fa-mobile-screen-button fa-2x mb-2"></i>
                                    <h6 class="fw-bold mb-2">Prosman App</h6>
                                    <p class="text-muted small">Ir a la descarga</p>
                                    <a href="https://play.google.com/store/apps/details?id=com.josuesito.RegistroApp&pli=1"
                                        target="_blank" class="btn btn-outline-primary btn-sm mt-auto">
                                        Revisar
                                    </a>
                                </div>
                            </div>

                        </div>

                        @if (
                            $contrato->status_ine == 0 &&
                                $contrato->status_firma == 0 &&
                                $contrato->status_anexos == 0 &&
                                $contrato->status_contratos == 0)
                            <div class="d-flex flex-column align-items-center mt-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10  rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-file-signature fs-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted small mb-0 fw-bold text-uppercase tracking-wide">Paso 3 de 3
                                        </p>
                                        <h5 class="mb-0 fw-bold">Proceso de Contratación</h5>
                                    </div>
                                </div>
                                @if ($contrato->pdf_status == 1)
                                <form action="{{ route('generar.pdf') }}" method="GET"
                                        class="w-100 d-flex justify-content-center">
                                        <button type="submit" class="btn btn-primary w-75 fw-bold">
                                            <i class="fa-solid fa-file-pdf me-2"></i>Generar Contrato digital PDF
                                        </button>
                                    </form>
                                @elseif ($contrato->pdf_status == 0)
                                    <div class="w-100 d-flex justify-content-center">
                                        <a href="{{ route('view.contrato') }}" target="_blank"
                                            class="btn btn-success w-75 fw-bold">
                                            <i class="fa-solid fa-check me-2"></i>
                                            Visualizar Contrato
                                        </a>
                                    </div>
                                @endif

                                <button type="button" class="btn btn-secondary w-75 fw-bold mt-3" data-bs-toggle="modal"
                                    data-bs-target="#modalCorreo" id="sendEmail">
                                    <i class="fa-solid fa-envelope me-2"></i>Enviar a mi correo
                                </button>
                                <div class="modal fade" id="modalCorreo" tabindex="-1"
                                    aria-labelledby="modalCorreoLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Enviar contrato por correo</h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <p>¿Deseas que te enviemos una copia de tu contrato a tu correo personal?
                                                </p>

                                                @if (session('success'))
                                                    <div class="alert alert-success">{{ session('success') }}</div>
                                                @endif

                                                @if (session('error'))
                                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                                @endif

                                                <form action="{{ route('enviar.contrato') }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary w-100">
                                                        Enviar ahora
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-light border text-center rounded-3 mt-4 text-muted ">
                                <i class="fa-solid fa-spinner fa-spin me-2 "></i> Aún faltan pasos por completar para
                                generar
                                tu contrato.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection





<script>
    document.addEventListener('DOMContentLoaded', function() {


      const pdfStatus = {{ $contrato->pdf_status ?? 1 }};
    const statusEncuesta = {{ $contrato->status_encuesta ?? 0 }};

   
    if (pdfStatus === 0 && statusEncuesta === 0) {
        setTimeout(function() {
            var myModal = new bootstrap.Modal(document.getElementById('modalEncuesta'));
            myModal.show();
        }, 2000);
    }


        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Muchas gracias!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Aceptar'
            });
        @endif

    });
</script>