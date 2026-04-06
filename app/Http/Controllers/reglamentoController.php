<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Contrato;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class reglamentoController extends Controller
{
    public function mostrarReglamento()
    {
        $idColaborador = auth()->user()->idColaborador;

     
        $data = DB::selectOne("
            SELECT 
                col.Nombre,
                col.Apellido_Paterno,
                col.Apellido_Materno,
                col.Email,
                col.Edad, 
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

        return view('contrats.reglamento', [
            'contrato' => $contrato,
            'nombreCompleto' => $nombreCompleto,
            'puesto' => $data->Puesto ?? "SIN PUESTO",
            'idColaborador' => $idColaborador,
            'estatus_contratoDigital' => $contrato->status_contratos ?? 1,
            'edad' => $data->Edad,
            'fechaIngreso' => $fechaIngreso,
            'fechaIngresoInicial' => $fechaIngresoInicial, 
            'fechaFinContrato' => $fechaFinContrato,
            'Sexo' => $data->Sexo,
            'claveLector' => $contrato->clave_lector,
            'estado_civil' => $contrato->estado_civil ?? 'NO DEFINIDO',
            'domicilio' => $domicilio,
            'rfc' => $data->RFC,
            'curp' => $data->CURP,
            'beneficiario' => $data->Emergencia_Nombre,
            'email' => $data->Email
        ]);
    }



     public function descargarReglamentoPdf()
    {
        $idColaborador = auth()->user()->idColaborador;

       
        $data = DB::selectOne("
            SELECT 
                col.Nombre,
                col.Apellido_Paterno,
                col.Apellido_Materno,
                col.Email,
                col.Edad, 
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
        $domicilio = trim(($data->Direccion ?? '') . ($data->Colonia ? ', ' . $data->Colonia : ''));
        $fechaIngreso = Carbon::parse($data->Fecha_Ingreso);
        $fechaIngresoInicial = $data->fecha_ingreso_Inicial ? Carbon::parse($data->fecha_ingreso_Inicial) : null;
        $fechaFinContrato = $fechaIngreso->copy()->addDays(30);

        $contrato = DB::table('contratos')
            ->where('idColaborador', $idColaborador)
            ->first();

        $viewData = [
            'contrato' => $contrato,
            'nombreCompleto' => $nombreCompleto,
            'puesto' => $data->Puesto ?? "SIN PUESTO",
            'idColaborador' => $idColaborador,
            'estatus_contratoDigital' => $contrato->status_contratos ?? 1,
            'edad' => $data->Edad,
            'fechaIngreso' => $fechaIngreso,
            'fechaIngresoInicial' => $fechaIngresoInicial, 
            'fechaFinContrato' => $fechaFinContrato,
            'Sexo' => $data->Sexo,
            'claveLector' => $contrato->clave_lector,
            'estado_civil' => $contrato->estado_civil ?? 'NO DEFINIDO',
            'domicilio' => $domicilio,
            'rfc' => $data->RFC,
            'curp' => $data->CURP,
            'beneficiario' => $data->Emergencia_Nombre,
            'email' => $data->Email
        ];

      
        $pdf = Pdf::loadView('contrats.reglamentopdf.reglamentoPDF', $viewData);

        
        $rutaGuardado = 'Datos_Colaborador/' . $idColaborador . '/historial/reglamento.pdf';

      
        Storage::disk('public')->put($rutaGuardado, $pdf->output());

       
        return $pdf->download('reglamento_interior.pdf');
    }



 
}
