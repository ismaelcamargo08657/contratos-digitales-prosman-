<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Contrato; 

class CallCenterController extends Controller
{
    public function iniciarEspejo(Request $request)
    {
        $request->validate([
            'idColaborador' => 'required|numeric'
        ]);

        $idColaborador = $request->idColaborador;

        // Buscamos el registro en la tabla de este proyecto
        $usuarioDestino = Contrato::where('idColaborador', $idColaborador)->first();

        if (!$usuarioDestino) {
            return back()->with('error', 'No se encontró un contrato para el ID: ' . $idColaborador);
        }

        // Sacamos el nombre para la tarjetita flotante
        $data = DB::selectOne("
            SELECT Nombre, Apellido_Paterno, Apellido_Materno
            FROM nxgcommx_intranet_cya.colaborador
            WHERE idColaborador = ?
        ", [$idColaborador]);

        $nombreCompleto = $data ? ($data->Nombre . ' ' . $data->Apellido_Paterno) : 'Colaborador';

        // Iniciamos el modo espejo guardando el ID del Call Center
        session([
            'modo_espejo' => true,
            'callcenter_id' => Auth::id(), 
            'espejo_nombre' => $nombreCompleto,
            'espejo_idColaborador' => $idColaborador
        ]);

        // Hacemos el cambio de cuerpo
        Auth::login($usuarioDestino);

        // Teletransporte a la última ubicación conocida
        $urlDestino = Cache::get('ultima_url_' . $idColaborador, route('home'));
        return redirect($urlDestino); 
    }

    public function sincronizarEspejo()
    {
        $idColaborador = Auth::user()->idColaborador;
        $urlDestino = Cache::get('ultima_url_' . $idColaborador, route('home'));
        return redirect($urlDestino);
    }

    public function salirEspejo()
    {
        $callcenterId = session('callcenter_id');
        session()->forget(['modo_espejo', 'callcenter_id', 'espejo_nombre']);

        if ($callcenterId) {
            Auth::loginUsingId($callcenterId);
        }

        return redirect()->route('callcenter.dashboard'); 
    }

public function dashboard()
    {
        // Traemos todos los contratos
        $colaboradores = \App\Models\Contrato::all();
        $usuariosAtrapados = [];

        foreach ($colaboradores as $col) {
            $id = $col->idColaborador;
            
            // 1. IGNORAR AL CALL CENTER (ID 262) PRIMERO QUE NADA
            if ($id == 262) continue;

            $ultimaActividad = Cache::get('ultima_actividad_' . $id);
            
            // 2. Si NO tiene actividad en caché (es null), lo saltamos antes de que explote
            if (!$ultimaActividad) continue;

            $minutos = $ultimaActividad->diffInMinutes(now());
            
            // Si lleva más de 2 horas inactivo, lo saltamos
            if ($minutos > 120) continue; 

            // Calculamos el semáforo
            if ($minutos < 10) {
                $estado = 'En línea';
                $color = 'success'; // Verde
            } elseif ($minutos >= 60) {
                $estado = 'Atorado (+1 hr)';
                $color = 'danger'; // Rojo
            } else {
                $estado = "Ausente ($minutos min)";
                $color = 'warning'; // Amarillo
            }

            // Sacamos el nombre real
            $data = DB::selectOne("SELECT Nombre, Apellido_Paterno FROM nxgcommx_intranet_cya.colaborador WHERE idColaborador = ?", [$id]);

            $usuariosAtrapados[] = (object)[
                'idColaborador' => $id,
                'nombre' => $data ? ($data->Nombre . ' ' . $data->Apellido_Paterno) : 'Colaborador ' . $id,
                'estado' => $estado,
                'color' => $color,
                'minutos' => $minutos
            ];
        }

        // Ordenamos la lista para que los que tienen MENOS minutos (En línea) salgan primero
        usort($usuariosAtrapados, function($a, $b) {
            return $a->minutos <=> $b->minutos;
        });

        return view('callcenter.dashboard', compact('usuariosAtrapados'));
    }

// 2. Guarda la alerta en la Caché
    public function enviarAlerta(Request $request, $id)
    {
        // Atrapamos el texto personalizado, si no hay, mandamos uno de apoyo
        $mensaje = $request->query('mensaje', 'Tu asesora  te sugiere revisar los campos de esta pantalla para poder avanzar.');

        Cache::put('alerta_colaborador_' . $id, $mensaje, now()->addMinutes(2));
        
        return response()->json(['status' => 'ok']);
    }
    // 3. El celular del usuario pregunta si hay alertas nuevas
    public function checkAlerta()
    {
        if (Auth::check() && !session('modo_espejo')) {
            $id = Auth::user()->idColaborador;
            $mensaje = Cache::get('alerta_colaborador_' . $id);
            
            if ($mensaje) {
                Cache::forget('alerta_colaborador_' . $id); // La borramos para que no suene 2 veces
                return response()->json(['alerta' => $mensaje]);
            }
        }
        return response()->json(['alerta' => null]);
    }


    // 4. El colaborador guarda lo que está tecleando en tiempo real
// 4. El colaborador guarda lo que está tecleando (y sus fotos) en tiempo real
    public function saveFormData(Request $request)
    {
        if (Auth::check() && !session('modo_espejo')) {
            $id = Auth::user()->idColaborador;
            
            // 1. Leemos lo que ya estaba en la Caché
            $dataAnterior = Cache::get('form_data_espejo_' . $id, []);
            
            // 2. Mezclamos lo nuevo con lo viejo (así no se borran las fotos)
            $dataNueva = array_merge($dataAnterior, $request->all());
            
            Cache::put('form_data_espejo_' . $id, $dataNueva, now()->addMinutes(5));
        }
        return response()->json(['status' => 'ok']);
    }

    // 5. El Call Center lee lo que tecleó el colaborador
    public function getFormData($id)
    {
        $data = Cache::get('form_data_espejo_' . $id, []);
        return response()->json($data);
    }

    
}