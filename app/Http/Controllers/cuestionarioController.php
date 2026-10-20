<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Contrato;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class cuestionarioController extends Controller
{
    public function cuestionario()
    {
        $idColaborador = auth()->user()->idColaborador;

     
        $data = DB::selectOne("
            SELECT 
                col.Nombre,
                col.Apellido_Paterno,
                col.Apellido_Materno,
                col.Email,
             
                col.Sexo,
                col.Direccion,
                col.Colonia,
                comp.Puesto,
                comp.RFC,
                comp.CURP,
                comp.Emergencia_Nombre,
                comp.Fecha_Ingreso,
                comp.fecha_ingreso_Inicial 
            FROM nxgcommx_intranet_cya.colaborador col
            LEFT JOIN nxgcommx_intranet_cya.complementos comp
                ON comp.id_colaborador = col.idColaborador
            WHERE col.idColaborador = ?
            LIMIT 1
        ", [$idColaborador]);

        if (!$data) {
            return abort(404, "No se encontró información del colaborador.");
        }

        $nombreCompleto = $data->Nombre . ' ' . $data->Apellido_Paterno . ' ' . $data->Apellido_Materno;
        $domicilio = trim(
            ($data->Direccion ?? '') .
                ($data->Colonia ? ', ' . $data->Colonia : '')
        );

        $fechaIngreso = Carbon::parse($data->Fecha_Ingreso);
        
     
        $fechaIngresoInicial = $data->fecha_ingreso_Inicial ? Carbon::parse($data->fecha_ingreso_Inicial) : null;
        
        $fechaFinContrato = $fechaIngreso->copy()->addDays(30);

        $contrato = DB::table('contratos')
            ->where('idColaborador', $idColaborador)
            ->first();



return view('contrats.cuestionariomedico4', [ 
    'contrato' => $contrato,
    'nombreCompleto' => $nombreCompleto,
    'puesto' => $data->Puesto ?? "SIN PUESTO",
    'idColaborador' => $idColaborador, 
    'estatus_contratoDigital' => $contrato->status_contratos ?? 1,
    'Fecha_Ingreso' => $data->Fecha_Ingreso,
    'fechaIngreso' => $fechaIngreso,
    'fechaIngresoInicial' => $fechaIngresoInicial, 
    'fechaFinContrato' => $fechaFinContrato,
    'Sexo' => $data->Sexo,
    'claveLector' => $contrato->clave_lector ?? '', 
    'estado_civil' => $contrato->estado_civil ?? 'NO DEFINIDO',
    'domicilio' => $domicilio,
    'rfc' => $data->RFC,
    'curp' => $data->CURP,
    'beneficiario' => $data->Emergencia_Nombre,
    'email' => $data->Email
]);
    }


    public function store(Request $request)
{
   
    $rules = [
        'idColaborador'           => 'required',
  
        'tratamiento_medico'      => 'required|in:si,no',
        'enfermedad_cronica'      => 'required|in:si,no',
        'q1_hospitalizado'        => 'required|in:si,no',
        'q2_medicamentos'         => 'required|in:si,no',
        'q5_pie_continuo'         => 'required|in:si,no',
        'q6_caminar'              => 'required|in:si,no',
        'q7_limitacion'           => 'required|in:si,no',
        'q8_obesidad'              => 'required|in:si,no',
        'q9_desmayos'             => 'required|in:si,no',
        'q10_respiratorias'       => 'required|in:si,no',
        'q11_vision'              => 'required|in:si,no',
        'q12_vision_doble'        => 'required|in:si,no',
        'q13_auditiva'            => 'required|in:si,no',
        'q14_coordinacion'        => 'required|in:si,no',
        'q15_psicologico'         => 'required|in:si,no',
        'q16_tratamiento'         => 'required|in:si,no',
        'q17_estres'              => 'required|in:si,no',
        'q18_alcohol'             => 'required|in:si,no',
        'q19_sustancias'          => 'required|in:si,no',
        'q20_adicciones'          => 'required|in:si,no',
        'q21_problemas_consumo'   => 'required|in:si,no',

     
        'detalle_tratamiento'        => 'required_if:tratamiento_medico,si|nullable|min:3',
        'especifique_enfermedad'     => 'required_if:enfermedad_cronica,si|nullable|min:3',
        'q1_motivo'                  => 'required_if:q1_hospitalizado,si|nullable|min:3',
        'q2_cuales_medicamentos'     => 'required_if:q2_medicamentos,si|nullable|min:3',
        'q7_descripcion_limitacion'  => 'required_if:q7_limitacion,si|nullable|min:3',
        'q16_detalle_tratamiento'    => 'required_if:q16_tratamiento,si|nullable|min:3',
    ];


    $messages = [
        'required'    => 'Esta respuesta es obligatoria.',
        'required_if' => 'Como seleccionaste "Sí", por favor escribe los detalles solicitados.',
        'min'         => 'El detalle debe tener al menos :min caracteres.',
    ];

 
    $request->validate($rules, $messages);



    return redirect()->back()->with('success', 'Cuestionario guardado correctamente.');
}
}





























