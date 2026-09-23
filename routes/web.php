<?php

use App\Http\Controllers\CuestionarioMedicoDataController;
use App\Http\Controllers\FlujoMainController;
use App\Http\Controllers\InformacionColaboradorController;
use App\Http\Controllers\SolicitudEmpleoDataController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\SolicitudEmpleoController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\Paso2ContratacionController;
use App\Http\Controllers\INEController;
use App\Http\Controllers\AnexosController;
use App\Http\Controllers\reglamentoController;
use App\Http\Controllers\cuestionarioController;


use App\Http\Controllers\MedicoController;



use App\Http\Controllers\EmailController;

Auth::routes();

Route::middleware(['auth'])->group(function () {





Route::prefix('callcenter')->middleware(['auth', 'solo_callcenter'])->group(function () {
        
        // 1. Vista del buscador y tabla de monitoreo en vivo
        Route::get('/dashboard', [App\Http\Controllers\CallCenterController::class, 'dashboard'])->name('callcenter.dashboard');

        // 2. Iniciar, sincronizar y salir del espejo
        Route::get('/espejo/iniciar', [App\Http\Controllers\CallCenterController::class, 'iniciarEspejo'])->name('callcenter.iniciar_espejo');
        Route::get('/espejo/sincronizar', [App\Http\Controllers\CallCenterController::class, 'sincronizarEspejo'])->name('callcenter.sincronizar');
        Route::get('/espejo/salir', [App\Http\Controllers\CallCenterController::class, 'salirEspejo'])->name('callcenter.salir_espejo');
        
        // 3. Puntero Virtual (Llamar la atención del colaborador)
        Route::match(['get', 'post'], '/espejo/alerta/{id}', [App\Http\Controllers\CallCenterController::class, 'enviarAlerta'])->name('callcenter.alerta');
        Route::get('/espejo/get-form/{id}', [App\Http\Controllers\CallCenterController::class, 'getFormData'])->name('callcenter.get_form');
    });
        
 


Route::get('/espejo/check-alerta', [App\Http\Controllers\CallCenterController::class, 'checkAlerta'])->name('callcenter.check_alerta');
Route::post('/espejo/sync-form', [App\Http\Controllers\CallCenterController::class, 'saveFormData'])->name('callcenter.sync_form');



    Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/informacion_basica', [App\Http\Controllers\InformacionBasicaController::class, 'index'])->name('informacion_basica');


    Route::get('/getInformation', [InformacionColaboradorController::class, 'index'])->name('informacionColaborador');





    Route::get('/soporte-en-vivo', function () {

        $idColaborador = \Illuminate\Support\Facades\Auth::user()->idColaborador;


        return view('soporte-vivo', [
            'idColaborador' => $idColaborador
        ]);
    })->middleware('auth')->name('soporte.vivo');




    Route::post('/anexos/aceptar', [App\Http\Controllers\AnexosController::class, 'aceptarAnexo'])->name('anexos.aceptar');


    Route::get('/anexos/cubredescansos', [AnexosController::class, 'mostrarCubres'])->name('anexos.cubres');
   
    Route::get('/reglamento/descargar', [reglamentoController::class, 'descargarReglamentoPdf'])->name('reglamento.descargar');
   

    Route::get('/main', [Paso2ContratacionController::class, 'mostrarMain'])->name('main');

    Route::get('/getStatusColaborador', [FlujoMainController::class, 'getStatus']);


    Route::get('/firma_digital', [INEController::class, 'vistaIne'])->name('firma_digital');

   
    Route::get('/view/contrato', [ContratoController::class, 'viewContrato'])->name('view.contrato');

    Route::get('/anexos', function () {
        return view('contrats.anexos');
    })->name('anexos');

    Route::get('/anexos', [AnexosController::class, 'mostrarAnexo'])
        ->name('anexos');
    //contrato

    Route::get('/contrato', [ContratoController::class, 'mostrarContrato'])->name('contrato');
    Route::get('/contratos', [ContratoController::class, 'mostrarContratopreterminado'])->name('contrato_preterminado');

    Route::post('/contrato/aceptar', [ContratoController::class, 'aceptarContrato'])
        ->name('contrato.aceptar');

    Route::get('/ver-documento-seguro', [INEController::class, 'mostrarDocumentoTemporal'])
        ->name('documento.temporal')
        ->middleware('signed');

    Route::post('/firma/resetear', [App\Http\Controllers\INEController::class, 'resetearFirma'])->name('firma.resetear');
    Route::post('/ine/resetear', [App\Http\Controllers\INEController::class, 'resetearINE'])->name('ine.resetear');

    Route::get('/contrato', [ContratoController::class, 'mostrarContrato'])->name('contrato');

    Route::get('/anexos/cya', [AnexosController::class, 'mostrarCya'])->name('anexoscya');
    Route::get('/anexos/afore', [AnexosController::class, 'mostrarAfore'])->name('anexos.afore');
    Route::get('/anexos/farmacias', [AnexosController::class, 'mostrarFarmacos'])->name('anexos.farmacos');
    Route::get('/anexos/unid', [AnexosController::class, 'mostrarUnid'])->name('anexosunid');
    Route::get('/anexos/talisis', [AnexosController::class, 'mostrarTalisis'])->name('anexos.talisis');
    Route::get('/anexos/dirego', [AnexosController::class, ' mostrarDirego'])->name('anexos.dirego');
    Route::get('/anexos/dirego', [AnexosController::class, 'mostrarDirego'])->name('anexosdirego');

  
    Route::get('/solicitud_empleo', [SolicitudEmpleoDataController::class, 'index'])->name('solicitud_empleo');

    Route::get('/cuestionario_medico', [CuestionarioMedicoDataController::class, 'index'])->name('cuestionario_medico');
    Route::post('/saveCuestionarioMedico', [CuestionarioMedicoDataController::class, 'store'])->name('saveCuestionarioMedico');
    Route::get('/c_datos_generales', function () {
        return view('contrats.cuestionario_medico.c_datos_generales');
    }); 

    Route::post('/aceptar-anexos', [ContratoController::class, 'aceptarAnexos'])->name('aceptar.anexos');

    Route::post('/update-contract', [ContratoController::class, 'updateStatusContratoDigital'])->name('update.contrat');
    // Email
    Route::post('/solicitud-empleo', [SolicitudEmpleoController::class, 'store'])->name('solicitud.store');

    Route::get('/generar-pdf', [PdfController::class, 'generar'])->name('generar.pdf');
    Route::post('/enviar-contrato', [EmailController::class, 'enviarContrato'])
        ->name('enviar.contrato');

    Route::post('/guardar-cuestionario-medico', [MedicoController::class, 'store'])->name('medico.store');

    Route::get('/contrato-cubredescansos', [ContratoController::class, 'mostrarContratoCubredescansos'])
        ->name('contrato.cubredescansos');

    Route::get('/contratacion/reglamento', [reglamentoController::class, 'mostrarReglamento'])->name('reglamento');

    Route::get('/cuestionario-medico', [cuestionarioController::class, 'cuestionario'])->name('cuestionario.create');

    Route::post('/aceptar-contrato', [ContratoController::class, 'aceptarContrato'])
        ->name('aceptar.contrato');

    Route::get('/contrats/main', [Paso2ContratacionController::class, 'mostrarMain'])
        ->name('contrats.main');

    Route::get('/tus-anexos', [AnexosController::class, 'mostrarAnexo'])->name('mostrar.anexos');

    Route::post('/guardar-ine-firma', [App\Http\Controllers\INEController::class, 'guardarINE'])
        ->name('guardar.ine');

    Route::post('/guardar-firma', [INEController::class, 'guardarFirma'])->name('guardar.firma');


    Route::post('/aceptar-anexo', [AnexosController::class, 'aceptarAnexo'])
        ->name('aceptar.anexo');




    Route::post('/cuestionario/guardar', [cuestionarioController::class, 'store'])->name('cuestionario.store');

    Route::post('/satisfaccion-contrato', [Paso2ContratacionController::class, 'storeSatisfaccion'])->name('satisfaccion.store');

    Route::post(
        '/guardar-datos-contrato',
        [InformacionColaboradorController::class, 'guardarDatos']
    )->name('contrato.guardar');
});

