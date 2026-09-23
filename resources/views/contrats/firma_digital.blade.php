@extends('layouts.app')

@section('content')
    <style>
        .upload-placeholder {
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            border: 2px dashed #adb5bd !important;
        }

        .upload-placeholder:hover {
            background-color: #e9ecef;
            border-color: #0d6efd !important;
            transform: scale(1.02);
        }

      
        .canvas-container {
            position: relative;
            background-color: #f8f9fa;
            border-radius: 1rem;
            overflow: hidden;
        }

        .canvas-line {
            position: absolute;
            bottom: 25%;
            left: 10%;
            right: 10%;
            height: 2px;
            background-color: #adb5bd;
            pointer-events: none;
            opacity: 0.5;
        }

        /* Botón de ayuda flotante sutil */
        .help-banner {
            background-color: #e0f2fe;
            border-left: 4px solid #0284c7;
            color: #0369a1;
        }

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
            0% {
                transform: translateY(0);
                box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7);
            }

            50% {
                transform: translateY(-5px);
                box-shadow: 0 0 0 12px rgba(13, 110, 253, 0);
            }

            100% {
                transform: translateY(0);
                box-shadow: 0 0 0 0 rgba(13, 110, 253, 0);
            }
        }
    </style>

    <main class="container py-5">

        <!-- HEADER PRINCIPAL -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-3 mb-md-0 d-flex align-items-center" style="
                        color: #fff !important;
                        background: rgba(0,0,0,.35);
                        padding: 8px 16px;
                        border-radius: 12px;
                        text-shadow: 0 1px 3px rgba(0,0,0,.4);
                        backdrop-filter: blur(4px);
                    ">
                <i class="fa-solid fa-id-card me-2"></i>
                Documentación y Firma
            </h3>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm rounded-pill fw-bold px-3"
                    style="background-color: white; color: #212529; border: 1px solid #dee2e6;"
                    onclick="location.reload();">
                    <i class="fa-solid fa-rotate me-1"></i> Actualizar página
                </button>
            </div>
        </div>

        <div class="card shadow-lg border-0 rounded-4 bg-white p-4 p-md-5">

            {{-- ==========================================
            ESTADO 1: SUBIR INE ($status_ine == 1)
            ========================================== --}}
            @if ($status_ine == 1)
                <div class="text-center mb-4">
                    <span class="badge bg-primary rounded-pill px-3 py-2 mb-2 fs-6">Paso 1 de 2</span>
                    <h4 class="fw-bold text-dark">Fotografías de tu Identificación (INE)</h4>
                    <p class="text-muted">Por favor, toma una foto clara de la parte frontal y trasera de tu INE original.</p>
                </div>

                <!-- Tarjetas de instrucciones visuales compactas -->
                <div class="row g-3 mb-4 justify-content-center">
                    <div class="col-md-6 col-lg-5">
                        <div class="d-flex align-items-center p-3 bg-light rounded-4 border">
                            <i class="fa-solid fa-lightbulb text-warning fa-2x me-3"></i>
                            <p class="mb-0 small text-muted">Asegúrate de que haya <strong>buena iluminación</strong> y que el
                                texto se pueda leer claramente.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-5">
                        <div class="d-flex align-items-center p-3 bg-light rounded-4 border">
                            <i class="fa-solid fa-crop-simple text-info fa-2x me-3"></i>
                            <p class="mb-0 small text-muted">Intenta que la credencial ocupe la mayor parte de la foto
                                <strong>sin cortar las orillas</strong>.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Formulario INE -->
                <form id="formIne" method="POST" action="{{ route('guardar.ine') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="idColaborador" value="{{ auth()->user()->idColaborador }}">

                    <div class="row g-4 text-center justify-content-center">

                        <!-- ANVERSO -->
                        <div class="col-md-5">
                            <label class="form-label d-block fw-bold fs-5 text-dark">Parte Frontal <span
                                    class="text-primary">*</span></label>
                            <p class="small text-muted mb-2">Donde está tu fotografía</p>

                            <div class="upload-placeholder rounded-4 p-4 d-flex flex-column align-items-center justify-content-center"
                                onclick="document.getElementById('ine_anverso').click();" style="min-height: 200px;">
                                <img id="preview_anverso" src="#" class="img-fluid rounded-3 d-none shadow-sm mb-2"
                                    style="max-height: 160px;">
                                <div id="icon_anverso">
                                    <i class="fa-solid fa-camera fa-3x text-secondary mb-2"></i>
                                    <h6 class="fw-bold text-dark mb-1">Toca para tomar foto</h6>
                                    <p class="small text-muted mb-0">o elegir de galería</p>
                                </div>
                            </div>
                            <input type="file" class="d-none" name="ine_anverso" id="ine_anverso" accept="image/*"
                                capture="environment" required onchange="previewImage(this, 'preview_anverso', 'icon_anverso')">
                        </div>

                        <!-- REVERSO -->
                        <div class="col-md-5">
                            <label class="form-label d-block fw-bold fs-5 text-dark">Parte Trasera <span
                                    class="text-primary">*</span></label>
                            <p class="small text-muted mb-2">Donde están los códigos QR</p>

                            <div class="upload-placeholder rounded-4 p-4 d-flex flex-column align-items-center justify-content-center"
                                onclick="document.getElementById('ine_reverso').click();" style="min-height: 200px;">
                                <img id="preview_reverso" src="#" class="img-fluid rounded-3 d-none shadow-sm mb-2"
                                    style="max-height: 160px;">
                                <div id="icon_reverso">
                                    <i class="fa-solid fa-camera fa-3x text-secondary mb-2"></i>
                                    <h6 class="fw-bold text-dark mb-1">Toca para tomar foto</h6>
                                    <p class="small text-muted mb-0">o elegir de galería</p>
                                </div>
                            </div>
                            <input type="file" class="d-none" name="ine_reverso" id="ine_reverso" accept="image/*"
                                capture="environment" required onchange="previewImage(this, 'preview_reverso', 'icon_reverso')">
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-5">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm px-5 fw-bold" id="btn_subir">
                            <i class="fa-solid fa-cloud-arrow-up me-2"></i> Enviar fotografías
                        </button>
                    </div>
                </form>
            @endif


            {{-- ==========================================
            ESTADO 2: FIRMAR DOCUMENTO ($status_ine == 0 && $status_firma == 1)
            ========================================== --}}
  @if ($status_ine == 0 && $status_firma == 1)
    <style>
        /* CRÍTICO: Evita que el navegador haga scroll o zoom al tocar el canvas */
        #signature-pad {
            touch-action: none; 
            background-color: #ffffff;
        }

        .upload-placeholder-firma {
            background-color: #f8f9fa;
            border: 2px dashed #adb5bd !important;
            cursor: pointer;
            transition: all 0.3s ease;
            height: 280px;
        }

        .upload-placeholder-firma:hover {
            background-color: #e9ecef;
            border-color: #0d6efd !important;
        }
    </style>

    <div class="text-center mb-4">
        <span class="badge bg-primary rounded-pill px-3 py-2 mb-2 fs-6">Paso 2 de 2</span>
        <h4 class="fw-bold text-dark">Dibuja tu firma digital</h4>
        <p class="text-muted">Procura que sea lo más parecida a la firma que está en tu credencial INE.</p>
    </div>

    <section id="firmadiv" class="p-0 border-0">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <!-- CONTENEDOR 1: LIENZO DIBUJO (Por defecto) -->
                <div id="contenedor-dibujo">
                    <div class="canvas-container border border-2 border-primary mb-3 shadow-sm rounded-3 overflow-hidden position-relative">
                        <div class="canvas-line" style="position: absolute; bottom: 25%; left: 5%; right: 5%; border-bottom: 2px dashed #ccc; pointer-events: none;"></div>
                        <canvas id="signature-pad" class="w-100" style="height: 280px; cursor: crosshair;"></canvas>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted small"><i class="fa-solid fa-fingerprint me-1"></i> Firma con tu dedo o ratón</span>
                        <button type="button" id="clear" class="btn btn-sm btn-outline-danger rounded-pill fw-bold">
                            <i class="fa-solid fa-eraser me-1"></i> Borrar
                        </button>
                    </div>
                </div>

                <!-- CONTENEDOR 2: SUBIR FOTO (Oculto por defecto) -->
                <div id="contenedor-foto" class="d-none">
                    <div class="upload-placeholder-firma rounded-4 p-4 d-flex flex-column align-items-center justify-content-center mb-3 shadow-sm" onclick="document.getElementById('input_foto_firma').click();">
                        
                        <img id="preview_firma_foto" src="#" class="img-fluid rounded-3 d-none shadow-sm mb-2" style="max-height: 200px; object-fit: contain;">
                        
                        <div id="icon_foto_firma" class="text-center">
                            <i class="fa-solid fa-camera fa-3x text-secondary mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">Toca para tomar foto</h6>
                            <p class="small text-muted mb-0">Firma en una hoja blanca, con tinta negra o azul y tómale una foto clara.</p>
                        </div>
                    </div>
                    <input type="file" class="d-none" id="input_foto_firma" accept="image/*" capture="environment">
                    
                    <div class="text-center mb-4">
                        <span class="text-muted small"><i class="fa-solid fa-lightbulb text-warning me-1"></i> Asegúrate de tener buena luz y no hacer sombra.</span>
                    </div>
                </div>

                <!-- TOGGLE ENTRE DIBUJAR Y FOTO -->
                <div class="text-center mb-4">
                    <button type="button" id="btn-toggle-firma" class="btn btn-link text-decoration-none fw-bold shadow-none p-0">
                        <i class="fa-solid fa-camera me-1"></i> ¿Se te dificulta dibujar? Toma una foto de tu firma
                    </button>
                </div>

                <form id="firmForm" method="POST" action="{{ route('guardar.firma') }}">
                    @csrf
                    <input type="hidden" name="idColaborador" value="{{ auth()->user()->idColaborador }}">
                    <input type="hidden" name="firma" id="firma"> <!-- Aquí irá el base64 final (ya sea dibujo o foto) -->
                    <input type="hidden" id="modo_firma" value="dibujo"> <!-- Para saber qué validar -->

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow fw-bold py-3" id="btnGuardarFirma">
                        <i class="fa-solid fa-check-circle me-2"></i> Guardar mi firma
                    </button>
                </form>

            </div>
        </div>
    </section>

    <!-- Librería Signature Pad -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ==========================================
            // LOGICA DEL LIENZO DE DIBUJO
            // ==========================================
            const canvas = document.getElementById('signature-pad');
            const signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgb(255, 255, 255)' 
            });

            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                const data = signaturePad.toData();
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear();
                signaturePad.fromData(data);
            }
            window.addEventListener("resize", resizeCanvas);
            resizeCanvas(); 

            document.getElementById('clear').addEventListener('click', function () {
                signaturePad.clear();
            });

            // ==========================================
            // LOGICA DEL TOGGLE DIBUJO/FOTO
            // ==========================================
            const btnToggle = document.getElementById('btn-toggle-firma');
            const contDibujo = document.getElementById('contenedor-dibujo');
            const contFoto = document.getElementById('contenedor-foto');
            const modoFirma = document.getElementById('modo_firma');
            const inputFoto = document.getElementById('input_foto_firma');
            let fotoBase64 = null; // Variable global para guardar la foto procesada

            btnToggle.addEventListener('click', function() {
                if(modoFirma.value === 'dibujo') {
                    contDibujo.classList.add('d-none');
                    contFoto.classList.remove('d-none');
                    modoFirma.value = 'foto';
                    btnToggle.innerHTML = '<i class="fa-solid fa-pen-nib me-1"></i> Prefiero dibujar mi firma en la pantalla';
                } else {
                    contFoto.classList.add('d-none');
                    contDibujo.classList.remove('d-none');
                    modoFirma.value = 'dibujo';
                    btnToggle.innerHTML = '<i class="fa-solid fa-camera me-1"></i> ¿Se te dificulta dibujar? Toma una foto de tu firma';
                    resizeCanvas(); // Reajustar canvas al volver a mostrarlo
                }
            });

            // ==========================================
            // PROCESAMIENTO DE LA FOTO (Limpiar a blanco y negro)
            // ==========================================
           inputFoto.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (!file) return;

                // 1. Mostrar un estado de "Procesando" visual al usuario
                const iconContainer = document.getElementById('icon_foto_firma');
                const originalIconHtml = iconContainer.innerHTML;
                iconContainer.innerHTML = '<i class="fa-solid fa-spinner fa-spin fa-3x text-primary mb-2"></i><h6 class="fw-bold text-primary mb-1">Optimizando firma...</h6><p class="small text-muted mb-0">Por favor espera un momento</p>';

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.src = e.target.result;
                    
                    img.onload = function() {
                        const tempCanvas = document.createElement('canvas');
                        const ctx = tempCanvas.getContext('2d');
                        
                        // 2. REDUCCIÓN AGRESIVA: 500px es perfecto para una firma y baja el peso un 80%
                        const maxWidth = 500; 
                        let width = img.width;
                        let height = img.height;
                        
                        if (width > maxWidth) {
                            height = Math.round((height * maxWidth) / width);
                            width = maxWidth;
                        }
                        
                        tempCanvas.width = width;
                        tempCanvas.height = height;

                        // Dibujar imagen redimensionada
                        ctx.drawImage(img, 0, 0, width, height);

                        // 3. Aplicar filtro de alto contraste (Blanco y Negro)
                        let imgData = ctx.getImageData(0, 0, width, height);
                        let pixels = imgData.data;
                        for (let i = 0; i < pixels.length; i += 4) {
                            let r = pixels[i];
                            let g = pixels[i + 1];
                            let b = pixels[i + 2];
                            
                            // Escala de grises
                            let grayscale = 0.3 * r + 0.59 * g + 0.11 * b;
                            // Umbral para hacerlo blanco y negro fuerte
                            let val = grayscale > 120 ? 255 : 0; 
                            
                            pixels[i] = val;     // R
                            pixels[i + 1] = val; // G
                            pixels[i + 2] = val; // B
                        }
                        ctx.putImageData(imgData, 0, 0);

                        // 4. COMPRESIÓN BASE64: Bajar calidad JPEG a 0.5 (50%)
                        fotoBase64 = tempCanvas.toDataURL('image/jpeg', 0.5);

                        // 5. Mostrar el preview al usuario
                        iconContainer.classList.add('d-none');
                        iconContainer.innerHTML = originalIconHtml; // Restaurar por si deciden tomar otra foto
                        
                        const preview = document.getElementById('preview_firma_foto');
                        preview.src = fotoBase64; 
                        preview.classList.remove('d-none');
                    };
                };
                reader.readAsDataURL(file);
            });

            // ==========================================
            // VALIDACIÓN Y ENVÍO DEL FORMULARIO
            // ==========================================
            document.getElementById('firmForm').addEventListener('submit', function (e) {
                e.preventDefault();

                const inputFirmaOculto = document.getElementById('firma');

                if (modoFirma.value === 'dibujo') {
                    if (signaturePad.isEmpty()) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Firma requerida',
                            text: 'Por favor, dibuja tu firma antes de continuar.',
                            confirmButtonColor: '#0d6efd',
                            confirmButtonText: 'Entendido'
                        });
                        return;
                    }
                    inputFirmaOculto.value = signaturePad.toDataURL('image/png');
                } 
                else if (modoFirma.value === 'foto') {
                    if (!fotoBase64) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Foto requerida',
                            text: 'Por favor, toma una foto de tu firma en papel blanco.',
                            confirmButtonColor: '#0d6efd',
                            confirmButtonText: 'Entendido'
                        });
                        return;
                    }
                    inputFirmaOculto.value = fotoBase64;
                }

                // Deshabilitar botón
                const btnSubmit = document.getElementById('btnGuardarFirma');
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Guardando...';

                this.submit();
            });
        });
    </script>
@endif

            {{-- ESTADOS DE VALIDACIÓN Y RECHAZO --}}
            @if ($status_ine == 0 && $status_firma == 0)
                <div class="text-center py-5">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3 text-success">
                        <i class="fa-solid fa-check-double fa-4x"></i>
                    </div>
                    <h3 class="fw-bold text-dark">¡Proceso completado!</h3>
                    <p class="text-muted fs-5">Has subido correctamente tus documentos y tu firma digital.</p>
                    <a href="{{ route('contrats.main') }}" class="btn btn-primary rounded-pill px-4 mt-3 fw-bold">Continuar
                        proceso</a>
                </div>
            @endif

            @if ($status_ine == 2)
                <div class="text-center py-4">
                    <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Validando...</span>
                    </div>
                    <h4 class="fw-bold text-dark">Estamos validando tu INE</h4>
                    <p class="text-muted">Este proceso puede tardar un par de minutos. Por favor, no cierres esta página.</p>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <img src="{{ asset('storage/Datos_Colaborador/' . auth()->user()->idColaborador . '/ine_anverso_' . auth()->user()->idColaborador . '.jpg') }}"
                            class="img-thumbnail shadow-sm rounded-3" style="max-height: 100px;">
                        <img src="{{ asset('storage/Datos_Colaborador/' . auth()->user()->idColaborador . '/ine_reverso_' . auth()->user()->idColaborador . '.jpg') }}"
                            class="img-thumbnail shadow-sm rounded-3" style="max-height: 100px;">
                    </div>
                </div>
            @endif

            @if ($status_ine == 3)
                <div class="text-center py-4 bg-danger bg-opacity-10 rounded-4 border border-danger">
                    <i class="fa-solid fa-id-card-clip fa-3x text-danger mb-3"></i>
                    <h4 class="fw-bold text-danger">Tu INE no pudo ser validada</h4>
                    <p class="text-dark mx-auto" style="max-width: 400px;">La foto estaba borrosa, incompleta o los datos no
                        coincidían. Por favor, toma la fotografía nuevamente procurando buena iluminación.</p>

                    <form action="{{ route('ine.resetear') }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-lg rounded-pill fw-bold shadow-sm">
                            <i class="fa-solid fa-camera-rotate me-2"></i> Volver a tomar fotos
                        </button>
                    </form>
                </div>
            @endif

            @if ($status_ine == 0 && $status_firma == 2)
                <div class="text-center py-4">
                    <div class="spinner-border text-warning mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Validando...</span>
                    </div>
                    <h4 class="fw-bold text-dark">Validando tu firma digital</h4>
                    <p class="text-muted">Estamos verificando que el trazo sea correcto.</p>

                    <div class="mt-4 bg-light border rounded-3 p-3 mx-auto" style="max-width: 300px;">
                        <img src="{{ asset('storage/Datos_Colaborador/' . auth()->user()->idColaborador . '/historial/firmas_colaborador/firma_' . auth()->user()->idColaborador . '.png') }}"
                            class="img-fluid" style="max-height: 100px;">
                    </div>
                </div>
            @endif

            @if ($status_ine == 0 && $status_firma == 3)
                <div class="text-center py-4 bg-danger bg-opacity-10 rounded-4 border border-danger">
                    <i class="fa-solid fa-signature fa-3x text-danger mb-3"></i>
                    <h4 class="fw-bold text-danger">Tu firma no fue aceptada</h4>
                    <p class="text-dark mx-auto" style="max-width: 400px;">El trazo no era legible, era muy pequeño o no se
                        parecía a la firma de tu identificación oficial.</p>

                    <form action="{{ route('firma.resetear') }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-lg rounded-pill fw-bold shadow-sm">
                            <i class="fa-solid fa-eraser me-2"></i> Volver a firmar
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </main>


    <!-- ==========================================
                 MODAL UNIFICADO DE AYUDA (ID CORREGIDO)
            ========================================== -->
    <div class="modal fade" id="modalAyudaGeneral" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">

                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-life-ring me-2"></i> Centro de Ayuda y Consejos
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- TIPS INE -->
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="fa-solid fa-camera text-secondary me-2"></i> Tips para fotos del INE:
                    </h6>
                    <ul class="text-muted small mb-3">
                        <li class="mb-1">Coloca tu INE sobre una superficie plana (como una mesa).</li>
                        <li class="mb-1">Evita que la luz del flash o el foco reflejen directamente en el plástico.</li>
                        <li class="mb-1">Asegúrate de no tapar ningún dato con tus dedos.</li>
                    </ul>

                    <!-- Ilustración animada de escaneo de INE -->
                    <div class="text-center mb-3">
                        <div class="p-2 bg-light border border-primary border-opacity-25 rounded-4 shadow-sm mx-auto d-inline-block"
                            style="max-width: 200px;">
                            <svg width="150" height="90" viewBox="0 0 180 110" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <style>
                                    @keyframes scanLaser {
                                        0% {
                                            transform: translateY(0px);
                                            opacity: 0.2;
                                        }

                                        50% {
                                            transform: translateY(90px);
                                            opacity: 1;
                                        }

                                        100% {
                                            transform: translateY(0px);
                                            opacity: 0.2;
                                        }
                                    }

                                    .laser-beam {
                                        animation: scanLaser 2.5s ease-in-out infinite;
                                    }
                                </style>
                                <rect x="10" y="10" width="160" height="90" rx="6" fill="#FFFFFF" stroke="#0d6efd"
                                    stroke-width="2.5" />
                                <rect x="18" y="16" width="144" height="12" rx="2" fill="#E2E8F0" />
                                <circle cx="26" cy="22" r="3" fill="#0d6efd" />
                                <rect x="34" y="20" width="60" height="4" rx="1" fill="#94A3B8" />
                                <rect x="18" y="34" width="32" height="42" rx="3" fill="#F1F5F9" stroke="#CBD5E1"
                                    stroke-width="1" />
                                <circle cx="34" cy="48" r="8" fill="#94A3B8" />
                                <path d="M 22 70 C 22 62, 46 62, 46 70" fill="#94A3B8" />
                                <rect x="56" y="36" width="75" height="5" rx="1.5" fill="#334155" />
                                <rect x="56" y="47" width="95" height="4" rx="1" fill="#94A3B8" />
                                <rect x="56" y="56" width="65" height="4" rx="1" fill="#94A3B8" />
                                <rect x="56" y="65" width="80" height="4" rx="1" fill="#94A3B8" />
                                <circle cx="148" cy="74" r="12" fill="#E0F2FE" stroke="#38BDF8" stroke-width="1"
                                    stroke-dasharray="2 2" />
                                <g class="laser-beam">
                                    <line x1="8" y1="10" x2="172" y2="10" stroke="#06B6D4" stroke-width="3"
                                        stroke-linecap="round" />
                                </g>
                            </svg>
                        </div>
                    </div>

                    <!-- TIPS FIRMA -->
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="fa-solid fa-pen-nib text-secondary me-2"></i> Tips para la firma:
                    </h6>
                    <ul class="text-muted small mb-2">
                        <li class="mb-1">Si estás en un celular, puedes ponerlo en forma horizontal (acostado) para tener
                            más espacio.</li>
                        <li class="mb-1">Si te equivocas, usa el botón "Borrar firma" las veces que necesites.</li>
                    </ul>

                    <!-- Ilustración de firma animada -->
                    <div class="text-center mb-3">
                        <div class="p-2 bg-light border border-primary border-opacity-25 rounded-4 shadow-sm mx-auto d-inline-block"
                            style="max-width: 180px;">
                            <svg width="90" height="60" viewBox="0 0 120 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <style>
                                    @keyframes drawSignature {
                                        0% {
                                            stroke-dashoffset: 220;
                                            opacity: 0;
                                        }

                                        15% {
                                            opacity: 1;
                                        }

                                        75% {
                                            stroke-dashoffset: 0;
                                            opacity: 1;
                                        }

                                        90% {
                                            stroke-dashoffset: 0;
                                            opacity: 0;
                                        }

                                        100% {
                                            stroke-dashoffset: 220;
                                            opacity: 0;
                                        }
                                    }

                                    .animated-path {
                                        stroke-dasharray: 220;
                                        stroke-dashoffset: 220;
                                        animation: drawSignature 3.5s ease-in-out infinite;
                                    }
                                </style>
                                <rect x="20" y="8" width="80" height="64" rx="8" fill="#FFFFFF" stroke="#0d6efd"
                                    stroke-width="3" />
                                <rect x="26" y="14" width="68" height="42" rx="4" fill="#F8FAFC" />
                                <line x1="32" y1="42" x2="88" y2="42" stroke="#CBD5E1" stroke-width="1.5"
                                    stroke-dasharray="3 3" />
                                <path class="animated-path"
                                    d="M 33 42 C 35 28, 38 25, 41 35 C 43 40, 44 43, 48 33 C 52 24, 55 38, 59 31 C 63 25, 65 22, 69 37 C 72 44, 75 29, 79 34 C 82 38, 84 33, 87 36"
                                    stroke="#0d6efd" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="60" cy="66" r="2" fill="#94A3B8" />
                            </svg>
                        </div>
                    </div>

                    <!-- CONTACTO SOPORTE -->
                    <div class="alert alert-secondary mb-0 text-center rounded-3 p-2">
                        <p class="mb-1 small fw-bold">¿Tienes dudas o algún inconveniente?</p>
                        <span class="small text-muted">Coméntaselo directamente a tu asesora en esta llamada; ella te
                            orientará paso a paso para resolverlo.</span>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-dark w-100 rounded-pill fw-bold"
                        data-bs-dismiss="modal">Entendido</button>
                </div>

            </div>
        </div>
    </div>



    <button type="button" class="floating-help-btn" data-bs-toggle="modal" data-bs-target="#modalAyudaGeneral">
        <i class="fa-solid fa-circle-question fa-bounce fs-4"></i>
        <span>¿Necesitas ayuda?</span>
    </button>



    <script>
        // Función para comprimir la imagen usando HTML5 Canvas
        async function compressImage(file, maxWidth = 1200, quality = 0.7) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = (event) => {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        let width = img.width;
                        let height = img.height;

                        // Mantener la proporción si la imagen es muy grande
                        if (width > maxWidth) {
                            height = Math.round((height * maxWidth) / width);
                            width = maxWidth;
                        }

                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, width, height);

                        // Convertir el canvas a Blob (JPEG con calidad del 70%)
                        canvas.toBlob((blob) => {
                            // Crear un nuevo archivo a partir del Blob
                            const newFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + ".jpg", {
                                type: 'image/jpeg',
                                lastModified: Date.now(),
                            });
                            resolve(newFile);
                        }, 'image/jpeg', quality);
                    };
                    img.onerror = (error) => reject(error);
                };
                reader.onerror = (error) => reject(error);
            });
        }

        // Interceptar el envío del formulario
        document.addEventListener('DOMContentLoaded', function () {
            const formIne = document.getElementById('formIne');

            if (formIne) {
                formIne.addEventListener('submit', async function (e) {
                    e.preventDefault(); // Detener el envío normal

                    const btnSubir = document.getElementById('btn_subir');
                    const originalText = btnSubir.innerHTML;

                    // Cambiar el estado del botón para indicar progreso
                    btnSubir.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Optimizando y subiendo...';
                    btnSubir.disabled = true;

                    try {
                        const inputAnverso = document.getElementById('ine_anverso');
                        const inputReverso = document.getElementById('ine_reverso');

                        // Comprimir anverso si existe
                        if (inputAnverso.files.length > 0) {
                            const compressedAnverso = await compressImage(inputAnverso.files[0]);
                            // Usar DataTransfer para reemplazar el archivo pesado por el ligero en el input
                            const dtAnverso = new DataTransfer();
                            dtAnverso.items.add(compressedAnverso);
                            inputAnverso.files = dtAnverso.files;
                        }

                        // Comprimir reverso si existe
                        if (inputReverso.files.length > 0) {
                            const compressedReverso = await compressImage(inputReverso.files[0]);
                            const dtReverso = new DataTransfer();
                            dtReverso.items.add(compressedReverso);
                            inputReverso.files = dtReverso.files;
                        }

                        this.submit();

                    } catch (error) {
                        console.error("Error al comprimir las imágenes:", error);
                        alert("Hubo un problema al procesar las fotografías. Intenta de nuevo.");
                        btnSubir.innerHTML = originalText;
                        btnSubir.disabled = false;
                    }
                });
            }
        });

        // Aquí puedes dejar tu función previewImage() que ya tenías declarada
    </script>
@endsection