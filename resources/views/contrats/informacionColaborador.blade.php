@extends('layouts.app')

@section('content')
    <style>
        .readonly-field {
            background-color: #f8f9fa !important;
            border: 1px dashed #ced4da !important;
            color: #6c757d !important;
            cursor: not-allowed;
            font-size: 1.05rem;
        }

        .editable-field {
            background-color: #f0f8ff !important;
            border: 2px solid #0d6efd !important;
            color: #212529 !important;
            font-size: 1.1rem;
            font-weight: 500;
            text-transform: uppercase;
        }
        
        .editable-field::placeholder {
            color: #6c757d;
            text-transform: none;
            font-weight: normal;
        }

        .help-badge {
            cursor: pointer;
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 20px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .help-badge:hover {
            background-color: #0b5ed7 !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.2);
        }

        /* Animación de pulso suave para los iconos de ayuda */
        @keyframes softPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.08); }
            100% { transform: scale(1); }
        }
        .pulse-icon {
            animation: softPulse 2s infinite ease-in-out;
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
            0% { transform: translateY(0); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
            50% { transform: translateY(-5px); box-shadow: 0 0 0 12px rgba(13, 110, 253, 0); }
            100% { transform: translateY(0); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }
    </style>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10"> 
                
                <div class="card shadow-lg border-0 rounded-4 mb-4">
                    <div class="card-header rounded-top-4 d-flex align-items-center justify-content-between px-4 py-3 colorprincipal" style="background-color: #0a192f; color: white;">
                        <h4 class="h5 mb-0 fw-bold">
                            <i class="fa-solid fa-id-card me-2"></i> Datos Personales - Paso 1/3
                        </h4>
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill fw-bold" style="font-size: 11px;">PROSMAN DIGITAL</span>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 bg-white">
                        
                        @if ($errors->any())
                            <div class="alert alert-danger d-flex align-items-center shadow-sm rounded-3">
                                <i class="fa-solid fa-triangle-exclamation fa-2x me-3"></i>
                                <div>
                                    <strong>¡Ojo! Faltan algunos datos:</strong>
                                    <ul class="mb-0 mt-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <div class="alert alert-info rounded-3 mb-4 border-start border-4 border-info shadow-sm" style="font-size: 1.1rem;">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>
                            <strong>Estimado colaborador:</strong> Revisa que tus datos sean correctos. Los campos marcados con un <strong>borde azul grueso</strong> son los que debes llenar tú mismo.
                        </div>

                        <form action="{{ route('contrato.guardar') }}" method="post" id="formDatosPersonales">
                            @csrf
                      
                            <div class="p-4 bg-light rounded-4 mb-4 border">
                                <h5 class="mb-4 fw-bold text-dark border-bottom pb-2">
                                    <i class="fa-solid fa-user me-2 colorsecundario"></i> Información General
                                </h5>

                                <div class="row g-4">
                                 
                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Nombre(s)</label>
                                        <input type="text" class="form-control text-capitalize readonly-field" value="{{ $data->Nombre }}" readonly name="Nombre" tabindex="-1">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Apellido Paterno</label>
                                        <input type="text" class="form-control text-capitalize readonly-field" value="{{ $data->Apellido_Paterno }}" readonly name="Apellido_Paterno" tabindex="-1">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Apellido Materno</label>
                                        <input type="text" class="form-control text-capitalize readonly-field" value="{{ $data->Apellido_Materno }}" readonly name="Apellido_Materno" tabindex="-1">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Fecha de Nacimiento</label>
                                        <input type="date" class="form-control readonly-field" name="fechaNacimiento" value="{{ $data->FechaNacimiento }}" readonly tabindex="-1">
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label text-muted fw-bold">Edad</label>
                                        <input type="text" class="form-control readonly-field text-center" value="{{ $data->Fecha_Nacimiento }}" readonly name="Edad" tabindex="-1">
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label text-muted fw-bold">Género</label>
                                        <input type="text" class="form-control readonly-field text-center" value="{{ $data->Sexo == 'H' ? 'Hombre' : 'Mujer' }}" readonly name="Sexo" tabindex="-1">
                                    </div>

                                    <div class="col-md-4">
                                        <label for="estadoCivil" class="form-label fw-bold text-primary">Estado Civil <span class="text-danger">*</span></label>
                                        <select name="estadoCivil" id="estadoCivil" class="form-select editable-field shadow-sm" required>
                                            <option value="" {{ old('estadoCivil') == '' ? 'selected' : '' }} disabled>Selecciona una opción...</option>
                                            <option value="Casado(a)" {{ old('estadoCivil') == 'Casado(a)' ? 'selected' : '' }}>Casado(a)</option>
                                            <option value="Soltero(a)" {{ old('estadoCivil') == 'Soltero(a)' ? 'selected' : '' }}>Soltero(a)</option>
                                            <option value="Divorciado(a)" {{ old('estadoCivil') == 'Divorciado(a)' ? 'selected' : '' }}>Divorciado(a)</option>
                                            <option value="Viudo(a)" {{ old('estadoCivil') == 'Viudo(a)' ? 'selected' : '' }}>Viudo(a)</option>
                                            <option value="Concubinato" {{ old('estadoCivil') == 'Concubinato' ? 'selected' : '' }}>Concubinato</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label class="form-label text-muted fw-bold mb-0">CURP</label>
                                            <span class="badge bg-secondary help-badge" data-bs-toggle="modal" data-bs-target="#exampleModalCurp">
                                                <i class="fa-solid fa-circle-question"></i> ¿Ayuda?
                                            </span>
                                        </div>
                                        <input type="text" class="form-control readonly-field" value="{{ $data->CURP }}" readonly name="CURP" tabindex="-1">
                                    </div>

                                    <div class="col-md-4">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label class="form-label text-muted fw-bold mb-0">RFC</label>
                                            <span class="badge bg-secondary help-badge" data-bs-toggle="modal" data-bs-target="#exampleModalRFC">
                                                <i class="fa-solid fa-circle-question"></i> ¿Ayuda?
                                            </span>
                                        </div>
                                        <input type="text" class="form-control readonly-field" value="{{ $data->RFC }}" readonly name="RFC" tabindex="-1">
                                    </div>

                                   
                                    <div class="col-md-4">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label for="claveElector" class="form-label fw-bold text-primary mb-0">Clave de Elector <span class="text-danger">*</span></label>
                                            <span class="badge bg-info text-dark help-badge border border-info" data-bs-toggle="modal" data-bs-target="#exampleModalCE">
                                                <i class="fa-solid fa-search"></i> ¿Dónde está?
                                            </span>
                                        </div>
                                        <input type="text" class="form-control editable-field shadow-sm" id="claveElector" required placeholder="Ingresa los 18 caracteres..." maxlength="18" name="claveElector" value="{{ old('claveElector') }}">
                                        <div class="invalid-feedback">Ingrese su Clave de Elector (18 caracteres).</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Teléfono</label>
                                        <input type="text" class="form-control readonly-field" value="{{ $data->Telefono }}" readonly name="Telefono" tabindex="-1">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Correo Electrónico</label>
                                        <input type="email" class="form-control readonly-field" value="{{ $data->Email }}" readonly name="Email" tabindex="-1">
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label text-muted fw-bold">Domicilio Actual</label>
                                        <input type="text" class="form-control text-capitalize readonly-field" value="{{ $data->Direccion }}" readonly name="Direccion" tabindex="-1">
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN: CONTACTO EMERGENCIA -->
                            <div class="p-4 bg-light rounded-4 mb-4 border">
                                <h5 class="mb-4 fw-bold text-dark border-bottom pb-2">
                                    <i class="fa-solid fa-phone-volume me-2 colorsecundario"></i> Contacto de Emergencia
                                </h5>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Nombre de Contacto</label>
                                        <input type="text" class="form-control readonly-field text-capitalize" value="{{ $data->Emergencia_Nombre }}" readonly name="Emergencia_nombre" tabindex="-1">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Teléfono</label>
                                        <input type="text" class="form-control readonly-field" value="{{ $data->Emergencia_Telefono }}" readonly name="Emergencia_telefono" tabindex="-1">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Parentesco</label>
                                        <input type="text" class="form-control readonly-field text-capitalize" value="{{ $data->Emergencia_Parentesco }}" readonly name="Emergencia_parentesco" tabindex="-1">
                                    </div>
                                </div>
                            </div>

                            <!-- SECCIÓN: CEDIS -->
                            <div class="p-4 bg-light rounded-4 mb-4 border">
                                <h5 class="mb-4 fw-bold text-dark border-bottom pb-2">
                                    <i class="fa-solid fa-briefcase me-2 colorsecundario"></i> Datos Laborales (Cedis)
                                </h5>
                                <div class="row g-4">
                                    <div class="col-md-3">
                                        <label class="form-label text-muted fw-bold">Nombre de Cedis</label>
                                        <input type="text" class="form-control readonly-field" value="{{ $data->Nombre_Cedis }}" readonly name="Nombre_Cedis" tabindex="-1">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label text-muted fw-bold">Ubicación</label>
                                        <input type="text" class="form-control readonly-field" value="{{ $data->Direccion_Cedis }}" readonly name="Direccion_Cedis" tabindex="-1">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-muted fw-bold">Responsable</label>
                                        <input type="text" class="form-control readonly-field" value="{{ $data->Responsable_Cedis }}" readonly name="Responsable_Cedis" tabindex="-1">
                                    </div>
                                </div>
                            </div>

                            <!-- BOTÓN GUARDAR (Abre modal de confirmación PROSMAN) -->
                            <div class="d-flex justify-content-center mt-5">
                                <button type="button" class="btn colorprincipal btn-primary btn-lg px-5 shadow-lg rounded-pill" style="font-size: 1.2rem;" data-bs-toggle="modal" data-bs-target="#modalId">
                                    <i class="fa-solid fa-arrow-right me-2"></i> Guardar y Continuar al Paso 2
                                </button>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

  
    <div class="modal fade" id="modalId" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog" aria-labelledby="modalTitleId" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header bg-light border-bottom p-3">
                    <h5 class="modal-title fw-bold text-dark" id="modalTitleId" style="font-size: 15px;">
                        <i class="fa-solid fa-circle-check me-2 text-primary"></i> Confirmación de Datos
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-muted" style="font-size: 14px;">
                    <p class="lead text-dark fw-medium mb-3" style="font-size: 15px;">
                        <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>
                        Al continuar, la información capturada y verificada será procesada para estructurar tu contrato digital oficial de <strong>PROSMAN</strong>.
                    </p>
                    <strong>¿Estás seguro de que todos los datos son válidos y deseas proceder al Paso 2?</strong>
                </div>
                <div class="modal-footer bg-light p-3 border-top rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times me-1"></i> Cancelar
                    </button>
                    <button type="submit" form="formDatosPersonales" class="btn btn-primary colorprincipal rounded-pill px-4">
                        <i class="fa-solid fa-check me-1"></i> Sí, proceder
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL AYUDA CURP -->
    <div class="modal fade" id="exampleModalCurp" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i> Ayuda CURP
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="text-muted small mb-3">
                        La Clave Única de Registro de Población (CURP) es un código alfanumérico oficial de 18 caracteres.
                    </p>
                    <a href="https://www.gob.mx/curp/" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm mb-4 px-4 fw-bold shadow-sm">
                        <i class="fa-solid fa-external-link me-2"></i> Consultar mi CURP oficial
                    </a>
                    <div class="bg-light p-3 rounded-4 border shadow-sm">
                        <img src="{{ asset('img/ayuda/CURO.png') }}" class="img-fluid rounded shadow-sm border bg-white p-1" alt="Ejemplo CURP" style="max-height: 160px;">
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-dark w-100 rounded-pill fw-bold" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL AYUDA RFC -->
    <div class="modal fade" id="exampleModalRFC" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i> Ayuda RFC
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="text-muted small mb-3">
                        El Registro Federal de Contribuyentes (RFC) es una clave personal de 13 caracteres emitida por el SAT.
                    </p>
                    <a href="https://www.sat.gob.mx/portal/public/tramites-y-servicios" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm mb-4 px-4 fw-bold shadow-sm">
                        <i class="fa-solid fa-external-link me-2"></i> Consultar RFC en el SAT
                    </a>
                    <div class="bg-light p-3 rounded-4 border shadow-sm">
                        <img src="{{ asset('img/ayuda/RFC.png') }}" class="img-fluid rounded shadow-sm border bg-white p-1" alt="Ejemplo RFC" style="max-height: 160px;">
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-dark w-100 rounded-pill fw-bold" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>

  
    <div class="modal fade" id="exampleModalCE" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i> ¿Dónde está mi Clave de Elector?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="text-dark small mb-3">
                        La clave de elector consta de <strong>18 caracteres</strong> y se localiza en la parte frontal de tu INE.
                    </p>
                    
                    <div class="p-3 bg-light border border-primary border-opacity-25 rounded-4 shadow-sm mx-auto mb-4 d-inline-block" style="max-width: 240px;">
                        <svg width="180" height="110" viewBox="0 0 180 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <style>
                                @keyframes pulseBox {
                                    0% { stroke-width: 2px; stroke: #0d6efd; }
                                    50% { stroke-width: 4px; stroke: #ffc107; }
                                    100% { stroke-width: 2px; stroke: #0d6efd; }
                                }
                                .highlight-area {
                                    animation: pulseBox 1.8s infinite ease-in-out;
                                }
                            </style>
                         
                            <rect x="10" y="10" width="160" height="90" rx="6" fill="#FFFFFF" stroke="#94A3B8" stroke-width="1.5"/>
                            <rect x="18" y="16" width="144" height="10" rx="2" fill="#E2E8F0"/>
                            <!-- Foto -->
                            <rect x="18" y="32" width="30" height="40" rx="3" fill="#F1F5F9" stroke="#CBD5E1" stroke-width="1"/>
                          
                            <rect class="highlight-area" x="53" y="55" width="105" height="18" rx="3" fill="#E0F2FE"/>
                            <rect x="58" y="60" width="95" height="8" rx="1.5" fill="#0d6efd"/>
                        </svg>
                    </div>
                    <span class="d-block small text-muted mb-3">El recuadro intermitente indica dónde encontrarla en tu credencial.</span>

                    <div class="bg-light p-3 rounded-4 border shadow-sm">
                        <img src="{{ asset('img/ayuda/INE.png') }}" class="img-fluid rounded shadow-sm border bg-white p-1" alt="Ubicación de Clave de Elector" style="max-height: 160px;">
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-dark w-100 rounded-pill fw-bold" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>

    <!-- AVISO INICIAL RECTIFICACIÓN -->
    <div class="modal fade" id="avisoRectificacion" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header colorprincipal">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-clipboard-check me-2"></i> Indicaciones importantes</h5>
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="fs-5 mb-3">Revisa tu información cuidadosamente:</p>
                    <ul class="list-unstyled" style="font-size: 1.1rem;">
                        <li class="mb-3"><i class="fa-solid fa-lock me-2"></i> Los campos con fondo gris ya están pre-llenados y bloqueados.</li>
                        <li class="mb-3"><i class="fa-solid fa-pen-to-square  me-2"></i> Los campos resaltados con <strong>borde azul</strong> deben ser llenados por ti.</li>
                    </ul>
                    <div class="alert alert-warning mt-4 mb-0">
                        <b><i class="fa-solid fa-triangle-exclamation me-2 text-danger"></i> Nota:</b> Asegúrate de que todos los datos sean verídicos antes de continuar.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-primary btn-lg w-100 rounded-pill" data-bs-dismiss="modal">¡Entendido, comenzar!</button>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTÓN FLOTANTE Y MODAL DE AYUDA GENERAL -->
    <button type="button" class="floating-help-btn" data-bs-toggle="modal" data-bs-target="#modalAyudaGeneral">
        <i class="fa-solid fa-circle-question fa-bounce fs-4"></i>
        <span>¿Necesitas ayuda?</span>
    </button>
    
    <div class="modal fade" id="modalAyudaGeneral" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-circle-question me-2"></i> Guía rápida: ¿Qué debo hacer en esta pantalla?
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="p-3 bg-light border border-primary border-opacity-25 rounded-4 shadow-sm mx-auto d-inline-block" style="max-width: 280px;">
                            <svg width="220" height="110" viewBox="0 0 220 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <style>
                                    /* Animación de parpadeo suave para los campos azules interactivos */
                                    @keyframes pulseBlueField {
                                        0% { stroke: #0d6efd; fill: #F0F8FF; }
                                        50% { stroke: #ffc107; fill: #FEF3C7; }
                                        100% { stroke: #0d6efd; fill: #F0F8FF; }
                                    }
                                    .interactive-blue-box {
                                        animation: pulseBlueField 2s infinite ease-in-out;
                                    }
                                    /* Animación de movimiento para el cursor simulado */
                                    @keyframes moveCursor {
                                        0% { transform: translate(0px, 0px); }
                                        50% { transform: translate(45px, 25px); }
                                        100% { transform: translate(0px, 0px); }
                                    }
                                    .animated-cursor {
                                        animation: moveCursor 3s infinite ease-in-out;
                                    }
                                </style>

                                <rect x="10" y="10" width="200" height="90" rx="8" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                
                                <rect x="18" y="18" width="85" height="12" rx="2" fill="#F1F5F9" stroke="#CBD5E1" stroke-width="1" stroke-dasharray="2 2"/>
                                <rect x="22" y="22" width="50" height="4" rx="1" fill="#94A3B8"/>
                                <circle cx="95" cy="24" r="3" fill="#64748B"/>

                                <rect x="110" y="18" width="85" height="12" rx="2" fill="#F1F5F9" stroke="#CBD5E1" stroke-width="1" stroke-dasharray="2 2"/>
                                <rect x="114" y="22" width="45" height="4" rx="1" fill="#94A3B8"/>
                                <circle cx="187" cy="24" r="3" fill="#64748B"/>

                                <rect x="18" y="36" width="85" height="12" rx="2" fill="#F1F5F9" stroke="#CBD5E1" stroke-width="1" stroke-dasharray="2 2"/>
                                <rect x="22" y="40" width="40" height="4" rx="1" fill="#94A3B8"/>

                                <rect class="interactive-blue-box" x="110" y="36" width="85" height="16" rx="3" stroke-width="2"/>
                                <rect x="116" y="42" width="50" height="5" rx="1.5" fill="#0d6efd"/>
                               
                                <path d="M 185 44 L 190 44 L 187.5 48 Z" fill="#0d6efd"/>

                                <rect x="18" y="65" width="177" height="28" rx="4" fill="#F8FAFC" stroke="#E2E8F0" stroke-width="1"/>
                                <circle cx="28" cy="79" r="6" fill="#0EA5E9"/>
                                <text x="26" y="82" fill="white" font-size="9" font-weight="bold">i</text>
                                <rect x="40" y="73" width="120" height="4" rx="1" fill="#64748B"/>
                                <rect x="40" y="81" width="90" height="4" rx="1" fill="#94A3B8"/>

                                <g class="animated-cursor">
                                    <path d="M 140 30 L 140 45 L 145 42 L 150 50 L 153 48 L 148 40 L 155 40 Z" fill="#1E293B" stroke="#FFFFFF" stroke-width="1"/>
                                </g>
                            </svg>
                        </div>
                    </div>
                  
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4 h-100 border">
                                <h6 class="fw-bold text-dark mb-2">
                                    <i class="fa-solid fa-lock text-secondary me-2"></i> 1. Campos Grises (Bloqueados)
                                </h6>
                                <p class="text-muted small mb-0">
                                    Tus datos como Nombre, CURP y Teléfono ya están registrados por seguridad. <strong>No necesitas modificarlos</strong>, solo léelos para verificar que sean correctos.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4 h-100 border border-primary">
                                <h6 class="fw-bold text-primary mb-2">
                                    <i class="fa-solid fa-pen-to-square me-2"></i> 2. Campos Azules (Obligatorios)
                                </h6>
                                <p class="text-muted small mb-0">
                                    Los recuadros con <strong>borde azul</strong> son los únicos que debes rellenar o seleccionar obligatoriamente (como tu Estado Civil y tu Clave de Elector).
                                </p>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="p-3 bg-info bg-opacity-10 rounded-4 border border-info">
                                <h6 class="fw-bold text-dark mb-2">
                                    <i class="fa-solid fa-magnifying-glass me-2"></i> ¿Dudas con algún dato?
                                </h6>
                                <p class="text-muted small mb-0">
                                    Si detectaste un error en tus datos, por favor comunícaselo a la persona que te está guiando en esta llamada. Proporciónales los datos que necesites corregir y ellos solicitarán el cambio al área correspondiente para corregir la información de manera segura.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-primary w-100 rounded-pill fw-bold py-2" data-bs-dismiss="modal">
                        ¡Entendido, continuar con mi registro!
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection