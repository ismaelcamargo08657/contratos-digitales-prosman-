@extends('layouts.app')

@section('content')
<div class="container py-5">
    
  
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-body p-5 text-center position-relative">
                    
                    <div class="mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-4 text-primary shadow-sm">
                            <i class="fa-solid fa-headset fa-3x"></i>
                        </div>
                    </div>
                    
                    <h4 class="fw-bold text-dark">Centro de Asistencia PROSMAN</h4>
                    <p class="text-muted mb-4">Ingresa el ID del colaborador para sincronizar tu pantalla con la suya en tiempo real, o selecciona uno de la lista de monitoreo.</p>

                    @if (session('error'))
                        <div class="alert alert-danger fw-bold rounded-3 text-start">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('callcenter.iniciar_espejo') }}" method="GET">
                        <div class="input-group input-group-lg mb-3 shadow-sm rounded-pill overflow-hidden border">
                            <span class="input-group-text bg-white border-0 text-primary ps-4">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="number" name="idColaborador" class="form-control border-0 ps-2" 
                                placeholder="Buscar por ID de Colaborador (Ej. 262)" required autocomplete="off">
                            <button class="btn btn-primary fw-bold px-5" type="submit">Visualizar</button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- 2. RADAR: MONITOREO EN VIVO                -->
    <!-- ========================================== -->
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-secondary m-0">
                    <i class="fa-solid fa-satellite-dish text-primary me-2"></i>Radar de Colaboradores
                </h5>
                <button onclick="location.reload()" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="fa-solid fa-rotate-right me-1"></i> Refrescar Radar
                </button>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 text-muted small py-3">ID</th>
                                    <th class="text-muted small py-3">Colaborador</th>
                                    <th class="text-muted small py-3">Estado</th>
                                    <th class="text-end pe-4 text-muted small py-3">Acción Rápida</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usuariosAtrapados as $user)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark">{{ $user->idColaborador }}</td>
                                    <td>
                                        <div class="d-flex align-items-center py-1">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                            <h6 class="mb-0 fw-bold">{{ $user->nombre }}</h6>
                                        </div>
                                    </td>
                                    <td>
                                        <!-- El color (success, danger, warning) viene del Controlador -->
                                        <span class="text-{{ $user->color }} fw-bold" style="font-size: 0.95rem;">
                                            <i class="fa-solid fa-circle me-1" style="font-size: 10px;"></i> {{ $user->estado }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <!-- Botón de acceso directo sin usar el buscador de arriba -->
                                        <a href="{{ route('callcenter.iniciar_espejo', ['idColaborador' => $user->idColaborador]) }}" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3 shadow-sm">
                                            <i class="fa-solid fa-eye me-1"></i> Espejo
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-inbox fa-3x text-light mb-3"></i><br>
                                        No hay colaboradores registrados recientemente.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection