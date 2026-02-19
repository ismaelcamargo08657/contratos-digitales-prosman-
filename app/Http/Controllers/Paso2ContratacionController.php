<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\TeamworkEvento;


class Paso2ContratacionController extends Controller
{
    public function mostrarMain()
    {

        $idUsuario = Auth::user()->idColaborador;


        $data = DB::selectOne("
            SELECT 
                col.Nombre,
                col.Apellido_Paterno,
                col.Apellido_Materno
            FROM nxgcommx_intranet_cya.contratos c
            INNER JOIN nxgcommx_intranet_cya.colaborador col
                ON c.idColaborador = col.idColaborador
            WHERE c.idColaborador = ?
        ", [$idUsuario]);

        $nombreCompleto = $data
            ? $data->Nombre . ' ' . $data->Apellido_Paterno . ' ' . $data->Apellido_Materno
            : 'COLABORADOR';


        $contrato = DB::table('contratos')
            ->where('idColaborador', $idUsuario)
            ->first();


        $eventoContrato = TeamworkEvento::where('colaborador_id', $idUsuario)
            ->where('tipo_actividad', 'contratos')
            ->whereIn('departamento', ['Operacion_CYA', 'UNID_LIMPIEZA'])
            ->orderByDesc('created_at')
            ->first();







        $tipoContrato = null;

        if ($eventoContrato) {
            if ($eventoContrato->tipo_contrato == 1) {
                $tipoContrato = 30;
            } elseif ($eventoContrato->tipo_contrato == 2) {
                $tipoContrato = 90;
            } elseif ($eventoContrato->tipo_contrato == 3) {
              
                $tipoContrato = 3; 
            }
        }

        return view('contrats.main', [
            'nombreCompleto' => $nombreCompleto,
            'contrato' => $contrato,
            'tipoContrato' => $tipoContrato,
        ]);
    }
}


        


