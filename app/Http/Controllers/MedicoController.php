<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medico;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;



class MedicoController extends Controller
{


public function store(Request $request)
    {
        $request->validate([
            'idColaborador' => 'required|integer',
        ]);

        $respuestas = $request->except(['_token', 'idColaborador', 'nombre_colaborador']);

        $cuestionario = Medico::updateOrCreate(
            ['idColaborador' => $request->idColaborador],
            [
                'respuestas' => $respuestas,
                'cuestionario' => 1
            ]
        );

        $diccionarioPreguntas = $this->getDiccionario();
        $idColaborador = $request->idColaborador;

        $data = \Illuminate\Support\Facades\DB::selectOne("
            SELECT Nombre, Apellido_Paterno, Apellido_Materno 
            FROM nxgcommx_intranet_cya.colaborador 
            WHERE idColaborador = ? 
            LIMIT 1
        ", [$idColaborador]);

        $nombreCompleto = $data ? "{$data->Nombre} {$data->Apellido_Paterno} {$data->Apellido_Materno}" : 'NOMBRE NO DISPONIBLE';

        $pdf = Pdf::loadView('medico.pdf', compact('cuestionario', 'diccionarioPreguntas', 'nombreCompleto', 'idColaborador'));
        $pdfContent = $pdf->output();

        // 1. Guardar usando el disco 'public' de Laravel (storage/app/public/Datos_Colaborador/...)
        $carpetaDestino = 'Datos_Colaborador/' . $idColaborador . '/historial/cuestionario medico';
        $nombreArchivo = 'Cuestionario_Medico_' . $idColaborador . '.pdf';

        if (!Storage::disk('public')->exists($carpetaDestino)) {
            Storage::disk('public')->makeDirectory($carpetaDestino);
        }
        Storage::disk('public')->put($carpetaDestino . '/' . $nombreArchivo, $pdfContent);

        // 2. Guardar en la nueva ruta física para Colaboradores (C:\inetpub\wwwroot\ipm\prosman\storage\app\public\Colaboradores\...)
        $rutaCa = storage_path("app/public/Colaboradores/{$idColaborador}/Otros/");

        if (!File::exists($rutaCa)) {
            File::makeDirectory($rutaCa, 0777, true, true);
        }

        File::put($rutaCa . "cuestionario_medico.pdf", $pdfContent);

        return redirect()->route('main')->with('success', 'Cuestionario médico guardado correctamente en ambas rutas.'); 
    }
    



    public function show($idColaborador)
    {
        $cuestionario = Medico::where('idColaborador', $idColaborador)->first();

        if (!$cuestionario) {
            return redirect()->back()->with('error', 'No hay cuestionario médico para este colaborador.');
        }


        $diccionarioPreguntas = $this->getDiccionario();

        return view('medico.show', compact('cuestionario', 'diccionarioPreguntas'));
    }


    private function getDiccionario()
    {
        return [
         
            'tratamiento_medico' => '1. ¿Se encuentra actualmente bajo tratamiento médico, farmacológico o terapéutico?',
            'detalle_tratamiento' => 'Detalle del tratamiento médico:',

            'enfermedad_cronica' => '2. ¿Padece alguna enfermedad crónica, degenerativa o de control permanente? (Por ejemplo: Diabetes, hipertensión, cardiopatías, arritmias, epilepsia, enfermedades tiroideas, cáncer, etc)',
            'especifique_enfermedad' => 'Especifique cuál enfermedad crónica:',

            'q1_hospitalizado' => '3. ¿Ha sido hospitalizado o intervenido quirúrgicamente en los últimos 5 años?',
            'q1_motivo' => 'Motivo de hospitalización:',

            'q2_medicamentos' => '4. ¿Consume medicamentos que causen somnolencia, alteren reflejos, disminuyan la concentración o afecten el estado de alerta?',
            'q2_cuales_medicamentos' => 'Indique cuáles medicamentos:',

            'q5_pie_continuo' => '5. ¿Puede permanecer de pie de manera continua durante turnos prolongados?',

            'q6_caminar' => '6. ¿Puede caminar constantemente en áreas amplias y desplazarse en escaleras sin limitación?',

            'q7_limitacion' => '7. ¿Presenta cualquier restricción o limitación física para realizar actividades como: desplazamiento continuo, carrera ligera, subir y bajar escaleras, reaccionar ante emergencias, brindar apoyo en evacuaciones?',
            'q7_descripcion_limitacion' => 'Describa la restricción o limitación:',

            'q8_obesidad' => '8. ¿Ha sido diagnosticado con obesidad severa o mórbida, o con alguna condición que limite la movilidad, resistencia, equilibrio o capacidad?',

            'q9_desmayos' => '9. ¿Ha presentado episodios de desmayos, síncopes, mareos, con-vulsiones o pérdida de estabilidad?',

            'q10_respiratorias' => '10. ¿Padece enfermedades respiratorias o cardiacas que limiten esfuerzo físico (asma severa, EPOC, apnea del sueño, arritmias, insuficiencia cardiaca, etc.)?',

            'q11_vision' => '11. ¿Tiene problemas de visión (aún con lentes) que dificulten la identificación de superficies, alturas, obstáculos o lectura de bitácoras?',

            'q12_vision_doble' => '12. ¿Padece visión doble, pérdida de enfoque, glaucoma, fotofobia severa o dificultades similares?',

            'q13_auditiva' => '13. ¿Presenta pérdida auditiva que dificulten escuchar instrucciones, alertas o señales de advertencia?',

            'q14_coordinacion' => '14. ¿Tiene problemas de coordinación motriz, reflejos lentos o movimientos involuntarios?',

            'q15_psicologico' => '15. ¿Ha sido diagnosticado con algún padecimiento psicológico o psiquiátrico que afecte su desempeño laboral?',

            'q16_tratamiento' => '16. ¿Ha recibido tratamiento psicológico o psiquiátrico en los últimos 5 años?',
            'q16_detalle_tratamiento' => 'Detalle del tratamiento psicológico:',

            'q17_estres' => '17. ¿Presenta dificultad para controlar el estrés, la ansiedad o la irritabilidad durante jornadas laborales exigentes?',

            'q18_alcohol' => '18. ¿Consume alcohol de manera frecuente (3 o más veces por semana)?',

            'q19_sustancias' => '19. ¿Ha utilizado o consumido sustancias psicotrópicas, estupefacientes o drogas ilegales?',

            'q20_adicciones' => '20. ¿Se encuentra o ha estado en tratamiento por adicciones?',

            'q21_problemas_consumo' => '21. ¿Ha tenido problemas laborales o personales derivados del consumo de alcohol, medicamentos o sustancias?',

            'q22_accidentes' => '22. ¿Ha sufrido accidentes laborales o personales que actualmente limiten su desempeño?',
            'q22_detalle_accidentes' => 'Detalle de los accidentes:',

            'q23_lesiones' => '23. ¿Ha presentado lesiones en columna, rodillas, tobillos, cadera, hombros o extremidades que afecten movilidad o fuerza?',

            'q24_apto' => '24. ¿Se considera actualmente apto para realizar funciones propias del puesto para el que fue contratado?',

            'q25_condicion' => '25. ¿Cuenta con la condición física necesaria para mantener un ritmo de trabajo sostenido durante la jornada?',

            'q26_condicion_medica' => '26. ¿Presenta alguna condición médica que pudiera agravarse durante el ejercicio de funciones?',
            'q26_especifique' => 'Especifique la condición médica:',

            // --- CUESTIONARIO DE ALERGIAS ---
            'a1_alergia_quimicos' => 'Alergias 1. ¿Presenta alergia, sensibilidad o reacción adversa a algún producto de limpieza, químico, desinfectante o solvente?',
            'a1_especifique_alergia' => 'Especifique alergia:',

            'a2_sensible_jabones' => 'Alergias 2. ¿Es alérgico(a) o sensible a jabones, detergentes, cloro, amoníaco, desengrasantes, ácidos, aromatizantes o sanitizantes?',
            'a2_cuales_jabones' => 'Indique cuáles:',

            'a3_reacciones_cutaneas' => 'Alergias 3. ¿Ha presentado reacciones cutáneas como comezón, ronchas, enrojecimiento, ardor, dermatitis o ampollas al contacto con productos de limpieza?',
            'a3_detalle_reacciones' => 'Detalle de reacción cutánea:',

            'a4_irritacion_ocular' => 'Alergias 4. ¿Ha presentado irritación ocular, lagrimeo excesivo, visión borrosa o ardor en los ojos al manipular productos químicos?',

            'a5_dificultad_respiratoria' => 'Alergias 5. ¿Ha presentado dificultad respiratoria, tos, estornudos frecuentes, opresión en el pecho o falta de aire al inhalar vapores de productos de limpieza?',

            'a6_diagnostico_alergia' => 'Alergias 6. ¿Cuenta con diagnóstico médico de alergia química, dermatitis por contacto, asma inducida por químicos u otra condición relacionada?',
            'a6_especifique_diagnostico' => 'Especifique diagnóstico:',

            'a7_equipo_proteccion' => 'Alergias 7. ¿Requiere el uso de equipo de protección especial (guantes específicos, mascarilla, gafas, respirador, cremas barrera) para manipular productos de limpieza?',
            'a7_cual_equipo' => 'Indique cuál equipo:',

            'a8_reaccion_previa' => 'Alergias 8. ¿Alguna reacción alérgica previa le ha impedido continuar labores o ha requerido atención médica?',
            'a8_detalle_reaccion' => 'Detalle de reacción previa:'
        ];
    }



    
    }





